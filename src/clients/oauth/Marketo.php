<?php
namespace verbb\consume\clients\oauth;

use verbb\consume\base\OAuthClient;

use craft\helpers\App;

use verbb\auth\Auth;
use verbb\auth\providers\Marketo as MarketoProvider;

class Marketo extends OAuthClient
{
    // Static Methods
    // =========================================================================

    public static function getOAuthProviderClass(): string
    {
        return MarketoProvider::class;
    }


    // Properties
    // =========================================================================

    public static string $providerHandle = 'marketo';
    public ?string $apiDomain = null;


    // Public Methods
    // =========================================================================

    public function getApiDomain(): ?string
    {
        return App::parseEnv($this->apiDomain);
    }

    public function getOAuthProviderConfig(): array
    {
        $config = parent::getOAuthProviderConfig();

        // Marketo shows this address with `/rest` on the end, but its token endpoint isn't under that
        $config['apiDomain'] ??= preg_replace('~/rest/?$~', '', (string)$this->getApiDomain());

        return $config;
    }


    // Protected Methods
    // =========================================================================

    protected function defineRules(): array
    {
        $rules = parent::defineRules();
        $rules[] = [['apiDomain'], 'required'];

        return $rules;
    }

}
