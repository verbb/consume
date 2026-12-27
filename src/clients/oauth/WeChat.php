<?php
namespace verbb\consume\clients\oauth;

use verbb\consume\base\OAuthClient;

use verbb\auth\Auth;
use verbb\auth\providers\WeChat as WeChatProvider;

class WeChat extends OAuthClient
{
    // Static Methods
    // =========================================================================

    public static function getOAuthProviderClass(): string
    {
        return WeChatProvider::class;
    }


    // Properties
    // =========================================================================

    public static string $providerHandle = 'weChat';


    // Public Methods
    // =========================================================================

    public function getOAuthProviderConfig(): array
    {
        $config = parent::getOAuthProviderConfig();

        // WeChat has its own names for these, and its provider only reads those
        $config['appid'] ??= $this->getClientId();
        $config['secret'] ??= $this->getClientSecret();
        $config['redirect_uri'] ??= $this->getRedirectUri();

        return $config;
    }

}
