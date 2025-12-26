<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Response;
use App\Models\MessageStore;
use App\Validation\ContactValidator;

final class ContactController
{
    /**
     * Display the contact form.
     */
    public function show(array $params = []): array
    {
        return Response::view('contact/show', [
            'errors' => [],
            'old' => [],
        ]);
    }

    /**
     * Process contact form submission.
     */
    public function store(array $params = []): array
    {
        // Validate CSRF token
        Csrf::requireValidFromPost();

        // Read and sanitize input
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $message = trim((string)($_POST['message'] ?? ''));

        $old = compact('name', 'email', 'message');

        // Validate input
        $errors = ContactValidator::validate($name, $email, $message);

        if (!empty($errors)) {
            return Response::view('contact/show', [
                'errors' => $errors,
                'old' => $old,
            ], 422);
        }

        // Store message in database
        $store = new MessageStore();
        $store->create($name, $email, $message);

        return Response::view('contact/success', [], 201);
    }
}