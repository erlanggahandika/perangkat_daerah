<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Exception untuk perubahan status permintaan yang tidak valid.
 */
class InvalidTransitionException extends RuntimeException
{
}
