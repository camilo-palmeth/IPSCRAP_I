<?php

namespace App\Exceptions;

use RuntimeException;

/** Error controlado de la aplicación: lleva el código HTTP y, si aplica, el detalle por campo. */
class AppException extends RuntimeException
{
    public function __construct(
        string $message,
        private int $httpCode = 400,
        private array $errors = []
    ) {
        parent::__construct($message);
    }

    public function getHttpCode(): int
    {
        return $this->httpCode;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
