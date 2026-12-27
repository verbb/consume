<?php
namespace verbb\consume\clients\oauth;

use verbb\consume\base\OAuthClient;

use craft\helpers\App;
use craft\helpers\UrlHelper;

use yii\base\InvalidConfigException;

use verbb\auth\providers\Generic as GenericProvider;

use League\OAuth1\Client\Credentials\TokenCredentials as OAuth1Token;
use League\OAuth2\Client\Token\AccessToken as OAuth2Token;

class Generic extends OAuthClient
{
    // Static Methods
    // =========================================================================

    public static function getOAuthProviderClass(): string
    {
        return GenericProvider::class;
    }


    // Properties
    // =========================================================================

    public static string $providerHandle = 'generic';
    public ?string $url = null;
    public ?string $authorizationUrl = null;
    public ?string $tokenUrl = null;
    public ?string $username = null;
    public ?string $password = null;
    public ?string $grant = 'authorization_code';


    // Public Methods
    // =========================================================================

    public function getUrl(): ?string
    {
        return App::parseEnv($this->url);
    }

    public function getAuthorizationUrl(): ?string
    {
        $authUrl = parent::getAuthorizationUrl();

        // Anything else, such as only a query string, would redirect to this site. The other grants don't use it.
        if ($this->getGrant() === 'authorization_code' && !UrlHelper::isFullUrl((string)$authUrl)) {
            throw new InvalidConfigException('The Authorization URL is blank or isn’t a full address.');
        }

        return $authUrl;
    }

    public function getTokenUrl(): ?string
    {
        return App::parseEnv($this->tokenUrl);
    }

    public function getGrant(): string
    {
        return $this->grant;
    }

    public function getAccessToken(): OAuth1Token|OAuth2Token|null
    {
        // There's no authorization code to exchange with this grant, just the account's own login
        if ($this->getGrant() === 'password') {
            return $this->getOAuthProvider()->getAccessToken('password', $this->getAccessTokenOptions(array_filter([
                'username' => App::parseEnv($this->username),
                'password' => App::parseEnv($this->password),
                'scope' => implode($this->scopeSeparator, $this->scopes),
            ])));
        }

        return parent::getAccessToken();
    }

    public function getOAuthProviderConfig(): array
    {
        $this->normalizeScopes();

        $config = parent::getOAuthProviderConfig();
        $config['urlAuthorize'] = App::parseEnv($this->authorizationUrl);
        $config['urlAccessToken'] = $this->getTokenUrl();
        $config['urlResourceOwnerDetails'] = $this->getUrl();
        $config['scopes'] = $this->scopes;
        $config['scopeSeparator'] = $this->scopeSeparator;
        $config['baseApiUrl'] = $this->getUrl();

        // Merge in any additional config options set at the template level
        $config = array_merge($config, $this->getProviderOptions());

        return $config;
    }


    // Protected Methods
    // =========================================================================

    protected function defineRules(): array
    {
        $rules = parent::defineRules();

        $rules[] = [
            ['url'], 'required', 'when' => function($model) {
                return $model->enabled;
            },
        ];

        $rules[] = [
            ['username', 'password'], 'required', 'when' => function($model) {
                return $model->enabled && $model->getGrant() === 'password';
            },
        ];

        return $rules;
    }

}
