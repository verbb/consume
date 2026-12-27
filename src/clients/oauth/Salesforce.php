<?php
namespace verbb\consume\clients\oauth;

use verbb\consume\base\OAuthClient;

use verbb\auth\Auth;
use verbb\auth\models\Token;
use verbb\auth\providers\Salesforce as SalesforceProvider;

class Salesforce extends OAuthClient
{
    // Static Methods
    // =========================================================================

    public static function getOAuthProviderClass(): string
    {
        return SalesforceProvider::class;
    }


    // Properties
    // =========================================================================

    public static string $providerHandle = 'salesforce';


    // Public Methods
    // =========================================================================

    public function getBaseApiUrl(?Token $token): ?string
    {
        // Each account has its own address, which Salesforce returns with the token
        return $token?->getToken()?->getValues()['instance_url'] ?? null;
    }

    public function getOAuthProviderConfig(): array
    {
        $config = parent::getOAuthProviderConfig();
        $config['baseApiUrl'] ??= fn(?Token $token) => $this->getBaseApiUrl($token);

        return $config;
    }
}
