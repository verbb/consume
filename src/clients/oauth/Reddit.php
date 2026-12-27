<?php
namespace verbb\consume\clients\oauth;

use verbb\consume\base\OAuthClient;

use Craft;
use craft\helpers\App;

use verbb\auth\Auth;
use verbb\auth\providers\Reddit as RedditProvider;

class Reddit extends OAuthClient
{
    // Static Methods
    // =========================================================================

    public static function getOAuthProviderClass(): string
    {
        return RedditProvider::class;
    }


    // Properties
    // =========================================================================

    public static string $providerHandle = 'reddit';
    public ?string $userAgent = null;


    // Public Methods
    // =========================================================================

    public function getUserAgent(): ?string
    {
        return App::parseEnv($this->userAgent);
    }

    public function getOAuthProviderConfig(): array
    {
        $config = parent::getOAuthProviderConfig();
        $config['userAgent'] ??= (string)$this->getUserAgent();

        return $config;
    }

    public function getAuthorizationUrlOptions(): array
    {
        $options = parent::getAuthorizationUrlOptions();

        // Reddit only gives out a refresh token when permanent access is requested. Without one, the connection ends after an hour.
        $options['duration'] = 'permanent';

        return $options;
    }


    // Protected Methods
    // =========================================================================

    protected function defineRules(): array
    {
        $rules = parent::defineRules();
        $rules[] = [['userAgent'], 'required'];
        $rules[] = [
            ['userAgent'], function(string $attribute) {
                // Reddit's provider refuses anything else
                if (!preg_match('~^.+:.+:.+ \(by /u/.+\)$~', (string)$this->getUserAgent())) {
                    $this->addError($attribute, Craft::t('consume', 'Use the format `platform:app ID:version (by /u/username)`.'));
                }
            },
        ];

        return $rules;
    }

}
