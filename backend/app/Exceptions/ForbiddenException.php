<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Exception ketika pengguna tidak memiliki hak akses.
 */
class ForbiddenException extends RuntimeException
{
}