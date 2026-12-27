<?php
namespace verbb\consume\clients;

use verbb\consume\base\Client;

use Craft;
use craft\base\MissingComponentInterface;
use craft\base\MissingComponentTrait;

use yii\base\NotSupportedException;

class MissingClient extends Client implements MissingComponentInterface
{
    // Traits
    // =========================================================================

    use MissingComponentTrait;


    // Static Methods
    // =========================================================================

    public static function displayName(): string
    {
        return Craft::t('consume', 'Missing Client');
    }

    public static function supportsConnection(): bool
    {
        return false;
    }


    // Properties
    // =========================================================================

    public static string $providerHandle = 'missingClient';
    public static string $type = 'missing';
    public static string $typeLabel = 'Missing';


    // Public Methods
    // =========================================================================

    public function getCpEditUrl(): ?string
    {
        // There's nothing to edit without the client's class
        return null;
    }

    public function isConfigured(): bool
    {
        return false;
    }
}
