<?php

function validateRequiredFields(array $input, array $required): ?string
{
    foreach ($required as $field) {
        if (!array_key_exists($field, $input)) {
            return "$field is required";
        }
    }
    return null;
}

function validateUserFields(array $input): ?string
{
    if (array_key_exists('name', $input)) {
        if (!is_string($input['name']) || trim($input['name']) === '') {
            return 'name must be a non-empty string';
        }
    }

    if (array_key_exists('age', $input)) {
        if (filter_var($input['age'], FILTER_VALIDATE_INT) === false || (int)$input['age'] < 1 || (int)$input['age'] > 150) {
            return 'age must be an integer between 1 and 150';
        }
    }

    if (array_key_exists('email', $input)) {
        if (!is_string($input['email']) || filter_var($input['email'], FILTER_VALIDATE_EMAIL) === false) {
            return 'email must be valid';
        }
    }

    return null;
}
