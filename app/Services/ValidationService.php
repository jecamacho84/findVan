<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;

class ValidationService
{
    public function validateRequired(array $data, array $required): void
    {
        foreach ($required as $field) {
            if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
                throw new InvalidArgumentException('O campo ' . $field . ' é obrigatório.');
            }
        }
    }
}
