<?php
declare(strict_types=1);

namespace App\Validation;

final class ContactValidator
{
    /**
     * Validate contact form data.
     *
     * @param string $name
     * @param string $email
     * @param string $message
     * @return array Array of error messages (empty if valid)
     */
    public static function validate(string $name, string $email, string $message): array
    {
        $errors = [];

        // Name validation
        if ($name === '') {
            $errors['name'] = 'El nombre es obligatorio.';
        } elseif (mb_strlen($name) > 120) {
            $errors['name'] = 'El nombre no puede superar 120 caracteres.';
        }

        // Email validation
        if ($email === '') {
            $errors['email'] = 'El email es obligatorio.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'El email no es válido.';
        } elseif (mb_strlen($email) > 254) {
            $errors['email'] = 'El email no puede superar 254 caracteres.';
        }

        // Message validation
        if ($message === '') {
            $errors['message'] = 'El mensaje es obligatorio.';
        } elseif (mb_strlen($message) > 5000) {
            $errors['message'] = 'El mensaje no puede superar 5000 caracteres.';
        }

        return $errors;
    }
}
