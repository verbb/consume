<?php
namespace verbb\consume\clients\credentials;

use verbb\consume\base\CredentialsClient;

use Craft;
use craft\helpers\App;

use verbb\auth\helpers\UrlHelper as AuthUrlHelper;

use Psr\Http\Message\ResponseInterface;

class Generic extends CredentialsClient
{
    // Properties
    // =========================================================================

    public static string $providerHandle = 'generic';
    public ?string $url = null;
    public array $queryParams = [];
    public array $headers = [];
    public array $httpAuth = [];

    private array $_repeatedRows = [];


    // Public Methods
    // =========================================================================

    public function init(): void
    {
        parent::init();

        // Clients saved after removing a row could be stored with the table's rows, rather than names and values
        $this->_normalizeRows('queryParams', true);
        $this->_normalizeRows('headers', true);
    }

    public function isConfigured(): bool
    {
        return (bool)$this->url;
    }

    public function request(string $method = 'GET', string $uri = '', array $options = []): ResponseInterface
    {
        // Guzzle's `query` option replaces a query string in the URL and in the client's own options. Adding this
        // client's params always sets that option, so carry over whatever it would have replaced.
        if ($this->queryParams && !isset($options['query'])) {
            $config = $this->getCredentialsProviderConfig();
            $url = $uri !== '' ? $uri : (string)($config['base_uri'] ?? '');
            $query = $config['query'] ?? explode('?', explode('#', $url)[0], 2)[1] ?? null;

            // Client types that extend this one can add to `query` as an array, so only leave it as text when parsing would change it
            if (is_string($query)) {
                parse_str($query, $parsed);

                if (urldecode(http_build_query($parsed)) === urldecode($query)) {
                    $query = $parsed;
                }
            }

            if ($query) {
                $options['query'] = $query;
            }
        }

        return parent::request($method, $uri, $options);
    }

    public function getCredentialsProviderOptions(array $options = []): array
    {
        $params = [];

        foreach ($this->queryParams as $key => $value) {
            // Some APIs have params that start with a `$`, such as `$limit`, so keep a name that isn't an environment variable
            $params[App::parseEnv($key) ?? $key] = $this->_parseValue($value);
        }

        if (!$params) {
            return $options;
        }

        $query = $options['query'] ?? [];

        // Keep a query string as it was written, as parsing it would lose repeated params and change some names
        if (is_string($query)) {
            $pairs = array_filter(explode('&', $query), fn($pair) => $pair !== '' && !array_key_exists(urldecode(explode('=', $pair, 2)[0]), $params));
            $pairs[] = http_build_query($params, '', '&', PHP_QUERY_RFC3986);

            $options['query'] = implode('&', array_filter($pairs));
        } else {
            $options['query'] = array_replace($query, $params);
        }

        return $options;
    }

    public function getCredentialsProviderConfig(): array
    {
        $url = App::parseEnv($this->url);

        $config = array_filter([
            'base_uri' => $url,
        ]);

        if ($this->headers) {
            foreach ($this->headers as $key => $value) {
                $config['headers'][App::parseEnv($key)] = $this->_parseValue($value);
            }
        }

        // The names can be in either order in the config file, or one can be left out
        $httpAuth = array_is_list($this->httpAuth) ? $this->httpAuth : array_replace(['username' => null, 'password' => null], $this->httpAuth);

        // Some APIs take a key as the username with no password, but Guzzle always needs both
        if (array_filter($httpAuth)) {
            $config['auth'] = array_map(fn($value) => (string)$this->_parseValue($value), array_pad(array_values($httpAuth), 2, null));
        }

        // Merge in any additional config options set at the template level
        return array_merge($config, $this->getProviderOptions());
    }

    public function getTableRows(string $attribute): array
    {
        // Include any repeated names, so they can be fixed
        return $this->_getRepeatedRows($attribute)['rows'] ?? parent::getTableRows($attribute);
    }

    public function validateRepeatedNames(string $attribute): void
    {
        if ($repeated = $this->_getRepeatedRows($attribute)) {
            $this->addError($attribute, Craft::t('consume', '“{name}” can only be used once.', ['name' => $repeated['name']]));
        }
    }

    public function beforeSave(bool $isNew): bool
    {
        // Normalise editable table values. A `beforeSaveClient` listener can add a row for a name that's already there, to replace it.
        $this->_normalizeRows('queryParams');
        $this->_normalizeRows('headers');

        if (isset($this->httpAuth[0])) {
            $this->httpAuth = [
                'username' => $this->httpAuth[0]['username'] ?? null,
                'password' => $this->httpAuth[0]['password'] ?? null,
            ];
        }

        return parent::beforeSave($isNew);
    }


    // Protected Methods
    // =========================================================================

    protected function defineRules(): array
    {
        $rules = parent::defineRules();

        $rules[] = [
            ['url'], 'required', 'when' => function($model) {
                return $model->enabled;
            },
        ];

        $rules[] = [['queryParams', 'headers'], 'validateRepeatedNames', 'skipOnEmpty' => false];

        return $rules;
    }


    // Private Methods
    // =========================================================================

    private function _getRepeatedRows(string $attribute): ?array
    {
        $repeated = $this->_repeatedRows[$attribute] ?? null;

        // The values could have been replaced since, such as by a `beforeSaveClient` listener
        return $repeated && $repeated['values'] === $this->$attribute ? $repeated : null;
    }

    private function _normalizeRows(string $attribute, bool $rememberRepeated = false): void
    {
        $rows = [];
        $values = [];
        $repeated = null;

        foreach ($this->$attribute as $key => $value) {
            // Editable table rows keep their original index when others are removed, so there might not be a first one
            if (is_array($value) && array_key_exists('key', $value)) {
                $key = $value['key'] ?? '';
                $value = $value['value'] ?? '';
            }

            $rows[] = ['key' => $key, 'value' => $value];

            // A blank header name fails every request
            if ((string)$key !== '') {
                $repeated ??= array_key_exists($key, $values) ? (string)$key : null;
                $values[$key] = $value;
            }
        }

        $this->$attribute = $values;

        // Only one value is kept for each name, so remember the rows to show them again with the error
        if ($repeated !== null && $rememberRepeated) {
            $this->_repeatedRows[$attribute] = ['name' => $repeated, 'rows' => $rows, 'values' => $values];
        }
    }

    private function _parseValue(mixed $value): mixed
    {
        $value = App::parseEnv($value);

        // Craft turns `true` and `false` in environment variables into booleans, but these are sent as text
        return is_bool($value) ? ($value ? 'true' : 'false') : $value;
    }

}
