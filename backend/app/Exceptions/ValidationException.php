<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Exception ketika validasi data gagal.
 */
class ValidationException extends RuntimeException
{
    /**
     * Menyimpan daftar kesalahan validasi.
     */
    private array $errors;

    /**
     * Membuat exception validasi.
     */
    public function __construct(
        array $errors,
        string $message = 'Validasi gagal'
    ) {
        $this->errors = $errors;

        parent::__construct($message);
    }

    /**
     * Mengambil seluruh kesalahan validasi.
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}