<?php
namespace verbb\consume\services;

use verbb\consume\Consume;
use verbb\consume\base\OAuthClient;
use verbb\consume\events\FetchEvent;
use verbb\consume\exceptions\ClientUnavailableException;
use verbb\consume\helpers\ExceptionHelper;
use verbb\consume\helpers\ResponseLimiter;
use verbb\consume\models\Settings;

use Craft;
use craft\base\Component;
use craft\helpers\ArrayHelper;
use craft\helpers\ConfigHelper;
use craft\helpers\DateTimeHelper;
use craft\helpers\Json;
use craft\helpers\UrlHelper;

use yii\base\Event;
use yii\caching\TagDependency;

use DateTime;
use DateTimeZone;
use Exception;
use Throwable;

use Twig\Markup;

use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Response;
use League\OAuth2\Client\Provider\Exception\IdentityProviderException;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;
use Symfony\Component\Serializer\Encoder\CsvEncoder;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use verbb\auth\helpers\UrlHelper as AuthUrlHelper;

class Service extends Component
{
    // Constants
    // =========================================================================

    public const EVENT_BEFORE_FETCH_DATA = 'beforeFetchData';

    private const CACHE_KEY_VERSION = 4;
    private const CACHED_RESPONSE_KEY = '__consumeResponse';

    /**
     * Request options that only affect Consume behaviour, not the underlying HTTP request or cached payload.
     */
    private const CONSUME_ONLY_OPTIONS = [
        'includeErrorResponse',
    ];


    // Properties
    // =========================================================================

    private bool $_lastFetchFailed = false;
    private ?int $_lastStatusCode = null;


    // Public Methods
    // =========================================================================

    public function fetchData(array|string $clientOpts, string $method = 'GET', string $uri = '', array $options = []): mixed
    {
        $event = new FetchEvent([
            'clientOpts' => $clientOpts,
            'method' => $method,
            'uri' => $uri,
            'options' => $options,
        ]);

        Event::trigger(self::class, self::EVENT_BEFORE_FETCH_DATA, $event);

        if (!$event->isValid) {
            return $event->response;
        }

        // Use any request changes made by event handlers
        $clientOpts = $event->clientOpts;
        $method = strtoupper($event->method);
        $uri = $event->uri;
        $options = $event->options;

        [$clientOpts, $options] = $this->_convertCapturedText([$clientOpts, $options]);

        $settings = Consume::$plugin->getSettings();

        // `cacheDuration` / per-request `enableCache` live on the client opts (not Guzzle $options).
        $cacheDuration = ArrayHelper::remove($clientOpts, 'cacheDuration', $settings->getCacheDuration());

        // Per-request: whether to read from cache first. Default matches plugin `enableCache` when omitted.
        $readFromCache = ArrayHelper::remove($clientOpts, 'enableCache', $settings->enableCache);

        // Plugin `enableCache` is the master switch: no cache reads or writes when disabled.
        $pluginCacheEnabled = $settings->enableCache;

        if (!$pluginCacheEnabled) {
            $readFromCache = false;
        }

        // Only interact with Craft cache for GET; POST/PUT/DELETE are never cached here.
        // A `sink` has to be written by a real request, so a cached response would leave it empty.
        if ($method !== 'GET' || !$pluginCacheEnabled || isset($options['sink']) || (is_array($clientOpts) && isset($clientOpts['sink']))) {
            return $this->fetchRawData($clientOpts, $method, $uri, $options);
        }

        // The settings form saves a number of seconds as a string, which would be read as a date interval
        $seconds = ConfigHelper::durationInSeconds(is_numeric($cacheDuration) ? (int)$cacheDuration : $cacheDuration);
        $cacheTags = ['consume'];
        $clientHandle = is_string($clientOpts) ? $clientOpts : ($clientOpts['handle'] ?? null);

        if (is_string($clientHandle) && $clientHandle !== '') {
            $cacheTags[] = 'consume:' . $clientHandle;
        }

        $cacheKey = $this->_getCacheKey($clientOpts, $method, $uri, $options, $seconds, $settings->maxResponseBytes);
        $cache = Craft::$app->getCache();

        $dependency = new TagDependency([
            'tags' => $cacheTags,
            'reusable' => true,
        ]);

        // Snapshot the tag state before fetching so an in-flight request cannot repopulate
        // a client cache after that client has been invalidated. Yii keeps the first snapshot for the rest of
        // the process, so clear it, or a queue worker would never cache again after an invalidation.
        TagDependency::resetReusableData();
        $dependency->evaluateDependency($cache);

        if ($readFromCache) {
            $fetchedData = null;

            $cacheData = $cache->getOrSet($cacheKey, function() use ($clientOpts, $method, $uri, $options, &$fetchedData) {
                $fetchedData = $this->fetchRawData($clientOpts, $method, $uri, $options);

                if ($this->_canCache($fetchedData)) {
                    return $this->_prepareForCache($fetchedData);
                }

                // Returning `false` ensures that the result is not cached, and evaluated next time
                return false;
            }, $seconds, $dependency);

            // An empty response is still a response, so only `false` means there's nothing cached
            if ($cacheData !== false) {
                return $this->_restoreFromCache($cacheData);
            }
        } else {
            // Skip cache read (fresh fetch), but still warm the cache for other requests when the plugin has caching on.
            $data = $this->fetchRawData($clientOpts, $method, $uri, $options);

            if ($this->_canCache($data)) {
                $cache->set($cacheKey, $this->_prepareForCache($data), $seconds, $dependency);
            }

            return $data;
        }

        return $fetchedData;
    }

    public function fetchRawData(array|string $clientOpts, string $method = '', string $uri = '', array $options = []): mixed
    {
        $this->_lastFetchFailed = false;
        $this->_lastStatusCode = null;

        try {
            // Check if we're dealing with a predefined client, either the handle of the client, or an object
            // with the handle, including extra client-based settings like headers, URL, format, etc
            if (is_string($clientOpts)) {
                $clientOpts = ['handle' => $clientOpts];
            }

            [$clientOpts, $options] = $this->_convertCapturedText([$clientOpts, $options]);

            // Detect what format we're needing to parse
            $format = ArrayHelper::remove($clientOpts, 'format', 'json');
            $handle = ArrayHelper::remove($clientOpts, 'handle');

            // See if we want to include any errors in the response, rather than return `null`
            $includeErrorResponse = ArrayHelper::remove($options, 'includeErrorResponse', false);

            // Otherwise, we're probably passing in Guzzle settings for an in-template call
            // Normalise the Base URI and URI
            $uri = ltrim($uri, '/');

            // A colon in the first part of a path, such as `places:search`, would be read as a URL's scheme
            if (preg_match('~^[^/?#]*:(?!//)~', $uri)) {
                $uri = './' . $uri;
            }

            // Normalize the Base URI if we provide a URI. Sometimes, we may provide the "Base URI" as
            // the full URL for the request which can throw an error if we add a trailing slash.
            // `baseUri` = `https://api.dev/v12/api.php`
            // We might also provide a URI when needs a trialing slash to work properly with Guzzle,
            // and according to their spec. This can be seen for some URLs like:
            // `baseUri` = `https://api.dev/v12.0`
            // `uri` = `test/endpoint`
            // where without the trailing slash, `v12.0` would be stripped. But would would want to include
            // the trailing slash if there was no URI, in case it's the full, absolute URL used as the Base URI.
            if ($uri) {
                if (isset($clientOpts['base_uri']) && !str_ends_with($clientOpts['base_uri'], '/')) {
                    $clientOpts['base_uri'] .= '/';
                }
            }

            if ($handle) {
                $client = Consume::$plugin->getClients()->getClientByHandle($handle, enabledOnly: true);

                if (!$client) {
                    throw new ClientUnavailableException('Client missing or disabled');
                }

                // Configure the client with any additional options passed in
                $client->setProviderOptions($clientOpts);

                if ($client instanceof OAuthClient) {
                    // Provide a nicer error message when token is missing
                    if (!$client->getToken()) {
                        throw new ClientUnavailableException('Client token missing, please ensure the client is connected');
                    }
                }

                // Make an authenticated request, either OAuth-based, or Guzzle
                $response = $client->request($method, $uri, $options);

                // Some client types return parsed data, which has no status of its own
                $this->_lastStatusCode = match (true) {
                    $response instanceof ResponseInterface => $response->getStatusCode(),
                    $client instanceof OAuthClient => $client->getLastStatusCode(),
                    default => null,
                };

                $this->_lastFetchFailed = $this->_isErrorResponse($response) || $this->_lastStatusCode >= 400;

                return $this->_parseResponse($format, $response);
            }

            $client = ResponseLimiter::withClient(
                Craft::createGuzzleClient($clientOpts),
                Consume::$plugin->getSettings()->maxResponseBytes,
            );

            $response = $client->request($method, $uri, $options);
            $this->_lastStatusCode = $response->getStatusCode();
            $this->_lastFetchFailed = $this->_isErrorResponse($response);

            return $this->_parseResponse($format, $response);
        } catch (Throwable $e) {
            $this->_lastFetchFailed = true;

            Consume::error('Unable to fetch data for client “{client}” ({exception}).', [
                'client' => $handle ?: 'on-demand',
                'exception' => ExceptionHelper::getSafeSummary($e),
            ]);

            // Check if we want to return any errors rather than just return `null`
            if ($e instanceof RequestException && $e->hasResponse() && $includeErrorResponse && !ResponseLimiter::isResponseTooLarge($e)) {
                return ['error' => $this->_parseErrorResponse($format, $e->getResponse())];
            }

            // Some APIs report an error with a 200 status, which an OAuth provider throws as its own exception
            if ($e instanceof IdentityProviderException && $includeErrorResponse) {
                $response = $e->getResponseBody();

                // Depending on the provider, this is the response, its body, its text or the parsed error
                if (is_string($response) || $response instanceof StreamInterface) {
                    $response = new Response(body: $response);
                }

                if ($response instanceof ResponseInterface) {
                    // The provider has already read this to find the error
                    if ($response->getBody()->isSeekable()) {
                        $response->getBody()->rewind();
                    }

                    $response = $this->_parseErrorResponse($format, $response);
                }

                return ['error' => $response];
            }
        }

        return null;
    }


    // Private Methods
    // =========================================================================

    private function _convertCapturedText(array $values): array
    {
        // Text captured with `{% set %}` is an object, which would be left out of a query string or form data
        array_walk_recursive($values, function(&$value) {
            $value = $value instanceof Markup ? (string)$value : $value;
        });

        return $values;
    }

    private function _canCache(mixed $data): bool
    {
        if ($data === null || $this->_lastFetchFailed) {
            return false;
        }

        // An API can answer with nothing and a 202 while it's still preparing the data
        return $data || $this->_lastStatusCode !== 202;
    }

    private function _isErrorResponse(mixed $response): bool
    {
        // Only possible when Guzzle's `http_errors` option is off, as an exception is thrown otherwise
        return $response instanceof ResponseInterface && $response->getStatusCode() >= 400;
    }

    private function _getCacheKey(array|string $clientOpts, string $method, string $uri, array $options, int $seconds, int $maximumBytes): string
    {
        return md5(Json::encode([
            self::CACHE_KEY_VERSION,
            $this->_normalizeClientOptsForCacheKey($clientOpts),
            $method,
            $uri,
            $this->_stripConsumeOnlyOptions($options),
            $seconds,
            $maximumBytes,
        ]));
    }

    /**
     * The body of a `raw` response is a stream, which can't be serialized, so cache its contents instead.
     */
    private function _prepareForCache(mixed $data): mixed
    {
        if (!$data instanceof ResponseInterface) {
            return $data;
        }

        $body = $data->getBody();
        $contents = (string)$body;

        if ($body->isSeekable()) {
            $body->rewind();
        }

        return [self::CACHED_RESPONSE_KEY => [$data->getStatusCode(), $data->getHeaders(), $contents, $data->getProtocolVersion(), $data->getReasonPhrase()]];
    }

    private function _restoreFromCache(mixed $data): mixed
    {
        if (is_array($data) && isset($data[self::CACHED_RESPONSE_KEY])) {
            return new Response(...$data[self::CACHED_RESPONSE_KEY]);
        }

        return $data;
    }

    private function _normalizeClientOptsForCacheKey(array|string $clientOpts): array
    {
        if (is_string($clientOpts)) {
            return ['handle' => $clientOpts];
        }

        ksort($clientOpts);

        return $clientOpts;
    }

    private function _stripConsumeOnlyOptions(array $options): array
    {
        return ArrayHelper::without($options, ...self::CONSUME_ONLY_OPTIONS);
    }

    private function _parseErrorResponse(string $format, ResponseInterface $response): mixed
    {
        try {
            return $this->_parseResponse($format, $response);
        } catch (Throwable) {
            // Servers and proxies often send errors as HTML whatever format was asked for, so return the body as it is
            return (string)$response->getBody();
        }
    }

    private function _parseResponse(string $format, mixed $response): mixed
    {
        // Check if already parsed, just return that (for OAuth clients that have their own parsing logic)
        if (!is_string($response) && !$response instanceof ResponseInterface) {
            return $response;
        }

        // OAuth clients return the body as a string for non-JSON responses (e.g. images)
        if (is_string($response)) {
            if ($format !== 'xml' && $format !== 'csv') {
                return $response;
            }

            $response = new Response(body: $response);
        }

        if ($response instanceof ResponseInterface) {
            $response = ResponseLimiter::limitResponse($response, Consume::$plugin->getSettings()->maxResponseBytes);
        }

        if ($format === 'raw') {
            return $response;
        }

        $body = $response->getBody()->getContents();

        if ($format === 'json') {
            return Json::decode($body);
        }

        if ($format === 'xml') {
            // Casting attributes rounds long IDs and drops zeros from versions and prices, so `_castXmlAttributes()` does it safely
            return $this->_castXmlAttributes((new XmlEncoder())->decode($body, 'xml', [XmlEncoder::TYPE_CAST_ATTRIBUTES => false]));
        }

        if ($format === 'csv') {
            // Headings are used as they are, so use a separator that won't appear in one. The default is a full stop.
            return (new CsvEncoder())->decode($body, 'csv', [CsvEncoder::KEY_SEPARATOR_KEY => "\x1F"]);
        }

        return $body;
    }

    /**
     * Casts numeric attributes to numbers, but only when the number is written exactly the same way.
     */
    private function _castXmlAttributes(mixed $data): mixed
    {
        if (!is_array($data)) {
            return $data;
        }

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->_castXmlAttributes($value);
            } elseif (is_string($value) && str_starts_with((string)$key, '@') && is_numeric($value) && (string)($value + 0) === $value) {
                $data[$key] = $value + 0;
            }
        }

        return $data;
    }

}
