<?php
namespace verbb\consume\clients\oauth;

use verbb\consume\base\OAuthClient;

use craft\helpers\App;

use verbb\auth\Auth;
use verbb\auth\providers\Mastodon as MastodonProvider;

class Mastodon extends OAuthClient
{
    // Static Methods
    // =========================================================================

    public static function getOAuthProviderClass(): string
    {
        return MastodonProvider::class;
    }


    // Properties
    // =========================================================================

    public static string $providerHandle = 'mastodon';
    public ?string $instance = null;


    // Public Methods
    // =========================================================================

    public function getInstance(): ?string
    {
        return App::parseEnv($this->instance);
    }

    public function getOAuthProviderConfig(): array
    {
        $config = parent::getOAuthProviderConfig();

        // With no address, leave it out so that the provider throws an error
        if ($instance = rtrim(trim((string)$this->getInstance()), '/')) {
            $config['instance'] ??= str_contains($instance, '://') ? $instance : "https://$instance";
        }

        return $config;
    }


    // Protected Methods
    // =========================================================================

    protected function defineRules(): array
    {
        $rules = parent::defineRules();
        $rules[] = [['instance'], 'required'];

        return $rules;
    }

}
