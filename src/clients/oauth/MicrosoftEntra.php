<?php
namespace verbb\consume\clients\oauth;

use verbb\consume\base\OAuthClient;

use Craft;
use craft\helpers\App;

use verbb\auth\providers\MicrosoftEntra as MicrosoftEntraProvider;

class MicrosoftEntra extends OAuthClient
{
    // Static Methods
    // =========================================================================

    public static function displayName(): string
    {
        return Craft::t('consume', 'Microsoft Entra');
    }

    public static function getOAuthProviderClass(): string
    {
        return MicrosoftEntraProvider::class;
    }


    // Properties
    // =========================================================================

    public static string $providerHandle = 'microsoftEntra';
    public ?string $tenant = 'common';


    // Public Methods
    // =========================================================================

    public function getTenant(): ?string
    {
        return App::parseEnv($this->tenant);
    }

    public function getOAuthProviderConfig(): array
    {
        $config = parent::getOAuthProviderConfig();

        // The provider builds its login URLs from the tenant, so an empty value falls back to any account type.
        $config['tenant'] = $this->getTenant() ?: 'common';

        return $config;
    }

    public function getAuthorizationUrlOptions(): array
    {
        $options = parent::getAuthorizationUrlOptions();

        // Microsoft rejects an empty scope, so use the provider's `User.Read` default until scopes are added.
        if (!$this->scopes) {
            unset($options['scope']);
        }

        return $options;
    }

}
