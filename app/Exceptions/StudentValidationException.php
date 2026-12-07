<?php

declare(strict_types=1);

namespace BloomRix\BE09\Exceptions;

use InvalidArgumentException;

final class StudentValidationException extends InvalidArgumentException
{
    public function __construct(
        private readonly array $errors
    ) {
        parent::__construct('Please correct the submitted student information.');
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}