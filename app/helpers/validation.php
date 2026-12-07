<?php

declare(strict_types=1);

function validate_required(array $fields, array $data): array
{
    $errors = [];
    foreach ($fields as $field) {
        if (!isset($data[$field]) || trim((string) $data[$field]) === '') {
            $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
        }
    }

    return $errors;
}

function validate_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function validate_amount(mixed $amount): bool
{
    if (!is_numeric($amount)) {
        return false;
    }

    $value = (float) $amount;
    return $value > 0 && $value <= 100000000;
}

function sanitize_text(string $value): string
{
    return trim(strip_tags($value));
}

function sanitize_email(string $email): string
{
    return strtolower(trim($email));
}
