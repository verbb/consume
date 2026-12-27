<?php
namespace verbb\consume\clients\oauth;

use verbb\consume\base\OAuthClient;

use craft\helpers\App;

use verbb\auth\Auth;
use verbb\auth\providers\Shopify as ShopifyProvider;

class Shopify extends OAuthClient
{
    // Static Methods
    // =========================================================================

    public static function getOAuthProviderClass(): string
    {
        return ShopifyProvider::class;
    }


    // Properties
    // =========================================================================

    public static string $providerHandle = 'shopify';
    public string $scopeSeparator = ',';
    public ?string $subdomain = null;


    // Public Methods
    // =========================================================================

    public function getSubdomain(): ?string
    {
        return App::parseEnv($this->subdomain);
    }

    public function getOAuthProviderConfig(): array
    {
        $config = parent::getOAuthProviderConfig();
        $shop = preg_replace('~^https?://|/+$~', '', trim((string)$this->getSubdomain())) ?: null;

        // The provider needs the full domain, but the field only asks for the subdomain
        $config['shop'] = $shop && !str_contains($shop, '.') ? "$shop.myshopify.com" : $shop;

        return $config;
    }


    // Protected Methods
    // =========================================================================

    protected function defineRules(): array
    {
        $rules = parent::defineRules();
        $rules[] = [['subdomain'], 'required'];

        return $rules;
    }

}
