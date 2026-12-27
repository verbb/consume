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
    public bool|string|null $expiringTokens = null;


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

    public function getAccessTokenOptions(array $options = []): array
    {
        $options = parent::getAccessTokenOptions($options);

        // Without this, Shopify gives new apps a token that its Admin API refuses
        return $this->expiringTokens ? $options + ['expiring' => 1] : $options;
    }

    public function beforeSave(bool $isNew): bool
    {
        // Clients saved before this setting existed don't have a value, and keep the tokens that they were set up for.
        // The form posts an empty string when it's off, which has to stay different from having no value.
        if ($isNew) {
            $this->expiringTokens ??= true;
        }

        return parent::beforeSave($isNew);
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
