<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Response;
use App\Middleware\AuthMiddleware;
use App\Models\MessageStore;

final class MessageController
{
    private MessageStore $store;

    public function __construct()
    {
        $this->store = new MessageStore();
    }

    /**
     * Display all messages.
     */
    public function index(array $params = []): array
    {
        // Require authentication
        if ($redirect = AuthMiddleware::requireAuth()) {
            return $redirect;
        }

        $messages = $this->store->all();

        return Response::view('admin/messages/index', [
            'messages' => $messages,
            'userEmail' => AuthMiddleware::userEmail(),
            'success' => Flash::get('success'),
            'error' => Flash::get('error'),
        ]);
    }

    /**
     * Mark a message as read.
     */
    public function markRead(array $params = []): array
    {
        // Require authentication
        if ($redirect = AuthMiddleware::requireAuth()) {
            return $redirect;
        }

        // Validate CSRF token
        Csrf::requireValidFromPost();

        // Get and validate ID
        $id = isset($params['id']) ? (int) $params['id'] : 0;

        if ($id <= 0) {
            Flash::set('error', 'ID de mensaje inválido.');
            return Response::redirect('/admin/messages');
        }

        $this->store->markRead($id);
        Flash::set('success', 'Mensaje marcado como leído.');

        return Response::redirect('/admin/messages');
    }

    /**
     * Delete a message.
     */
    public function destroy(array $params = []): array
    {
        // Require authentication
        if ($redirect = AuthMiddleware::requireAuth()) {
            return $redirect;
        }

        // Validate CSRF token
        Csrf::requireValidFromPost();

        // Get and validate ID
        $id = isset($params['id']) ? (int) $params['id'] : 0;

        if ($id <= 0) {
            Flash::set('error', 'ID de mensaje inválido.');
            return Response::redirect('/admin/messages');
        }

        $this->store->delete($id);
        Flash::set('success', 'Mensaje eliminado correctamente.');

        return Response::redirect('/admin/messages');
    }
}
