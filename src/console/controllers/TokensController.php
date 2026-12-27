<?php
namespace verbb\consume\console\controllers;

use verbb\consume\Consume;
use verbb\consume\base\OAuthClient;
use verbb\consume\helpers\ExceptionHelper;

use Craft;
use craft\helpers\Console;

use yii\console\Controller;
use yii\console\ExitCode;

use Throwable;

use verbb\auth\Auth;
use verbb\auth\events\TokenEvent;
use verbb\auth\services\Tokens;

/**
 * Manages OAuth tokens.
 */
class TokensController extends Controller
{
    // Properties
    // =========================================================================

    /**
     * @var string|null The Consume client handle.
     */
    public ?string $handle = null;


    // Public Methods
    // =========================================================================

    public function options($actionID): array
    {
        $options = parent::options($actionID);

        if ($actionID === 'refresh') {
            $options[] = 'handle';
        }

        return $options;
    }

    /**
     * Refresh tokens.
     */
    public function actionRefresh(): int
    {
        if (!$this->handle) {
            $this->stderr('You must specify a Consume client.' . PHP_EOL, Console::FG_RED);

            return ExitCode::UNSPECIFIED_ERROR;
        }

        $client = Consume::$plugin->getClients()->getClientByHandle($this->handle);

        if (!$client) {
            $this->stderr('Unable to find client for ' . $this->handle . '.' . PHP_EOL, Console::FG_RED);

            return ExitCode::UNSPECIFIED_ERROR;
        }

        if (!$client instanceof OAuthClient) {
            $this->stderr('The client ' . $this->handle . ' doesn’t use OAuth, so it has no token to refresh.' . PHP_EOL, Console::FG_RED);

            return ExitCode::UNSPECIFIED_ERROR;
        }

        $token = $client->getToken();

        if (!$token) {
            $this->stderr('The client ' . $this->handle . ' isn’t connected.' . PHP_EOL, Console::FG_RED);

            return ExitCode::UNSPECIFIED_ERROR;
        }

        $previous = [$token->accessToken, $token->expires];
        $saved = false;

        // Some providers, such as Strava, answer a refresh with the same token
        $onSave = function(TokenEvent $event) use (&$saved, $token) {
            $saved = $saved || $event->token->id === $token->id;
        };

        $tokens = Auth::getInstance()->getTokens();
        $tokens->on(Tokens::EVENT_AFTER_SAVE_TOKEN, $onSave);

        try {
            $token = $client->getOAuthProvider()->refreshToken($token, true);
        } catch (Throwable $e) {
            Consume::error('Unable to refresh token for “{client}” ({exception}).', [
                'client' => $this->handle,
                'exception' => ExceptionHelper::getSafeSummary($e),
            ]);

            $token = null;
        } finally {
            $tokens->off(Tokens::EVENT_AFTER_SAVE_TOKEN, $onSave);
        }

        // The stored token is returned as it was when the provider refuses the request or there's no refresh token
        if (!$token || (!$saved && [$token->accessToken, $token->expires] === $previous)) {
            $reason = $token && !$token->refreshToken ? ' The provider didn’t give it a refresh token.' : '';
            $this->stderr('Unable to refresh token for ' . $this->handle . '.' . $reason . PHP_EOL, Console::FG_RED);

            return ExitCode::UNSPECIFIED_ERROR;
        }

        $this->stdout('Token refreshed.' . PHP_EOL, Console::FG_GREEN);

        return ExitCode::OK;
    }
}
