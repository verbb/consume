<?php
namespace verbb\consume\models;

use verbb\consume\helpers\ResponseLimiter;

use Craft;
use craft\base\Model;
use craft\helpers\ConfigHelper;

use Throwable;

class Settings extends Model
{
    // Constants
    // =========================================================================

    public const DEFAULT_CACHE_DURATION = 'PT1H';


    // Properties
    // =========================================================================

    public string $pluginName = 'Consume';
    public bool $enableCache = true;
    public mixed $cacheDuration = self::DEFAULT_CACHE_DURATION;
    public int $maxResponseBytes = ResponseLimiter::DEFAULT_MAX_BYTES;
    public ?string $redirectUri = null;


    // Public Methods
    // =========================================================================

    public function getCacheDuration(): mixed
    {
        // A blank field is saved as `null`, which Craft would treat as no expiry
        return $this->cacheDuration === null || $this->cacheDuration === '' ? self::DEFAULT_CACHE_DURATION : $this->cacheDuration;
    }

    public function validateCacheDuration(string $attribute): void
    {
        if (is_numeric($this->$attribute)) {
            return;
        }

        try {
            ConfigHelper::durationInSeconds($this->$attribute);
        } catch (Throwable) {
            $this->addError($attribute, Craft::t('consume', 'Cache Duration must be a date interval, such as “PT1H”, or a number of seconds.'));
        }
    }


    // Protected Methods
    // =========================================================================

    protected function defineRules(): array
    {
        $rules = parent::defineRules();

        $rules[] = [['pluginName'], 'trim'];
        $rules[] = [['pluginName'], 'required'];
        $rules[] = [['maxResponseBytes'], 'integer', 'min' => 1];

        // The field is hidden when the cache is off, so an error on it couldn't be seen
        $rules[] = [
            ['cacheDuration'], 'validateCacheDuration', 'when' => function($model) {
                return $model->enableCache;
            },
        ];

        return $rules;
    }
}
