<?php
namespace verbb\consume\exceptions;

use Exception;

/**
 * Thrown before a request is made. The message is logged, so it must be fixed text with no private details.
 */
class ClientUnavailableException extends Exception
{
}
