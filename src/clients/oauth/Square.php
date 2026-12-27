<?php
namespace verbb\consume\clients\oauth;

use verbb\consume\base\OAuthClient;

use verbb\auth\Auth;
use verbb\auth\models\Token;
use verbb\auth\providers\Square as SquareProvider;

class Square extends OAuthClient
{
    // Static Methods
    // =========================================================================

    public static function getOAuthProviderClass(): string
    {
        return SquareProvider::class;
    }


    // Properties
    // =========================================================================

    public static string $providerHandle = 'square';


    // Public Methods
    // =========================================================================

    public function getBaseApiUrl(?Token $token): ?string
    {
        return 'https://connect.squareup.com/v2';
    }

    public function getOAuthProviderConfig(): array
    {
        $config = parent::getOAuthProviderConfig();
        $config['baseApiUrl'] ??= fn(?Token $token) => $this->getBaseApiUrl($token);

        return $config;
    }
}
