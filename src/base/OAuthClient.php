<?php
namespace verbb\consume\base;

use verbb\consume\Consume;
use verbb\consume\helpers\ResponseLimiter;

use Craft;
use craft\helpers\StringHelper;

use Exception;

use verbb\auth\Auth;
use verbb\auth\base\OAuthProviderInterface;
use verbb\auth\base\OAuthProviderTrait;
use verbb\auth\helpers\RedirectUri;
use verbb\auth\models\Token;

use League\OAuth1\Client\Server\Server as OAuth1Provider;
use League\OAuth2\Client\Provider\AbstractProvider as OAuth2Provider;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Middleware;

use Psr\Http\Message\ResponseInterface;

abstract class OAuthClient extends Client implements OAuthProviderInterface
{
    // Static Methods
    // =========================================================================

    public static function supportsConnection(): bool
    {
        return true;
    }


    // Properties
    // =========================================================================

    public static string $type = 'oauth';
    public static string $typeLabel = 'OAuth';
    public array $scopes = [];
    public string $scopeSeparator = ' ';

    private ?int $_lastStatusCode = null;


    // Traits
    // =========================================================================

    use OAuthProviderTrait {
        getClient as private _getClient;
        getOAuthProvider as private _getOAuthProvider;
        request as private _request;
    }


    // Public Methods
    // =========================================================================

    public function init(): void
    {
        parent::init();

        // Older versions could store blank rows, or the table's rows, which would look like a change the next time a client is saved
        $this->normalizeScopes();
    }

    public function getOAuthProvider(): OAuth1Provider|OAuth2Provider
    {
        $provider = $this->_getOAuthProvider();

        // League's OAuth 1 client creates its own HTTP client for each handshake request,
        // which prevents Consume from enforcing the response boundary.
        if ($provider instanceof OAuth1Provider) {
            throw new Exception('OAuth 1 providers are not supported.');
        }

        // Use Craft's Guzzle config for token requests as well, which a site behind a proxy relies on
        $config = array_replace_recursive($provider->getHttpClient()->getConfig(), $this->_getGuzzleConfig());

        $provider->setHttpClient(ResponseLimiter::withClient(
            new GuzzleClient($config),
            Consume::$plugin->getSettings()->maxResponseBytes,
        ));

        return $provider;
    }

    public function request(string $method = 'GET', string $uri = '', array $options = [])
    {
        // Request options can also be given along with the client's handle, so use those as defaults
        $defaults = $this->getProviderOptions();

        if (isset($defaults['headers'], $options['headers'])) {
            // Header names aren't case-sensitive, so the request's own replace a default in any case
            $names = array_map('strtolower', array_keys($options['headers']));
            $headers = array_filter($defaults['headers'], fn($name) => !in_array(strtolower($name), $names, true), ARRAY_FILTER_USE_KEY);

            $options['headers'] = array_merge($headers, $options['headers']);
        }

        return $this->_request($method, $uri, array_merge($defaults, $options));
    }

    public function getClient(): GuzzleClient
    {
        $client = ResponseLimiter::withClient(
            $this->_getClient(),
            Consume::$plugin->getSettings()->maxResponseBytes,
        );

        // Requests only return the parsed body, so keep the status to tell when that's an error
        $config = $client->getConfig();
        $config['handler']->remove('consume-status');
        $config['handler']->push(Middleware::mapResponse(function(ResponseInterface $response) {
            $this->_lastStatusCode = $response->getStatusCode();

            return $response;
        }), 'consume-status');

        return new GuzzleClient($config);
    }

    public function getLastStatusCode(): ?int
    {
        return $this->_lastStatusCode;
    }

    public function settingsAttributes(): array
    {
        // These won't be picked up in a Trait
        $attributes = parent::settingsAttributes();
        $attributes[] = 'clientId';
        $attributes[] = 'clientSecret';
        $attributes[] = 'scopes';

        // Some providers have their own default for this, which isn't a setting to save
        return array_values(array_diff($attributes, ['scopeSeparator']));
    }

    public function getSettingsHtml(): ?string
    {
        $this->normalizeScopes();

        $handle = StringHelper::toKebabCase(static::$providerHandle);
        $variables = $this->getSettingsHtmlVariables();

        return Craft::$app->getView()->renderTemplate("consume/clients/oauth/_types/$handle", $variables);
    }

    public function isConfigured(): bool
    {
        return $this->clientId && $this->clientSecret;
    }

    public function isConnected(): bool
    {
        return (bool)$this->getToken();
    }

    public function getRedirectUri(): ?string
    {
        return RedirectUri::getCallbackUri(Consume::$plugin->getSettings()->redirectUri, 'consume/auth/callback');
    }

    public function getAuthorizationUrlOptions(): array
    {
        $this->normalizeScopes();

        // Leave the option out so that the provider's default scopes are used, as an empty value would replace them
        if (!$this->scopes) {
            return [];
        }

        // Create custom scopes with the provided scope separator, and still pass in as an array so that
        // they're merged with the default provider scopes as well.
        $scopes = implode($this->scopeSeparator, $this->scopes);

        return [
            'scope' => [$scopes],
        ];
    }

    public function getToken(): ?Token
    {
        if ($this->id) {
            $token = Auth::getInstance()->getTokens()->getTokenByOwnerReference('consume', $this->id);

            if ($token?->providerType === static::class) {
                return $token;
            }
        }

        return null;
    }

    public function beforeSave(bool $isNew): bool
    {
        $this->normalizeScopes();

        return parent::beforeSave($isNew);
    }


    // Protected Methods
    // =========================================================================

    protected function defineRules(): array
    {
        $rules = parent::defineRules();

        $rules[] = [
            ['clientId', 'clientSecret'], 'required', 'when' => function($model) {
                return $model->enabled;
            },
        ];

        return $rules;
    }

    protected function normalizeScopes(): void
    {
        $scopes = [];

        foreach ($this->scopes as $scope) {
            if (is_array($scope)) {
                $scope = $scope['scope'] ?? null;
            }

            if ($scope !== null && $scope !== '') {
                $scopes[] = (string)$scope;
            }
        }

        $this->scopes = $scopes;
    }

    protected function isValidHostnameLabel(mixed $value): bool
    {
        return is_string($value) && preg_match('/\A[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\z/i', $value) === 1;
    }
}
