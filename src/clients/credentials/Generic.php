<?php
namespace verbb\consume\clients\credentials;

use verbb\consume\base\CredentialsClient;

use Craft;
use craft\helpers\App;

use verbb\auth\helpers\UrlHelper as AuthUrlHelper;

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

    public function getCredentialsProviderOptions(array $options = []): array
    {
        foreach ($this->queryParams as $key => $value) {
            $options['query'][App::parseEnv($key)] = App::parseEnv($value);
        }

        return $options;
    }

    public function getCredentialsProviderConfig(): array
    {
        $url = App::parseEnv($this->url);

        $config = array_filter([
            'base_uri' => rtrim($url, '/'),
        ]);

        if ($this->headers) {
            foreach ($this->headers as $key => $value) {
                $config['headers'][App::parseEnv($key)] = App::parseEnv($value);
            }
        }

        if ($auth = array_filter(array_values($this->httpAuth))) {
            foreach ($auth as $value) {
                $config['auth'][] = App::parseEnv($value);
            }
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

}
