<?php
namespace verbb\consume\clients\oauth;

use verbb\consume\base\OAuthClient;

use craft\helpers\App;

use verbb\auth\Auth;
use verbb\auth\providers\Docusign as DocusignProvider;

class Docusign extends OAuthClient
{
    // Static Methods
    // =========================================================================

    public static function getOAuthProviderClass(): string
    {
        return DocusignProvider::class;
    }


    // Properties
    // =========================================================================

    public static string $providerHandle = 'docusign';
    public bool|string $useSandbox = false;


    // Public Methods
    // =========================================================================

    public function getUseSandbox(): string
    {
        // This is `null` when the setting is an environment variable that doesn't exist
        return (string)App::parseBooleanEnv($this->useSandbox);
    }

    public function getOAuthProviderConfig(): array
    {
        $config = parent::getOAuthProviderConfig();
        $config['sandbox'] = (bool)$this->getUseSandbox();

        return $config;
    }

}
