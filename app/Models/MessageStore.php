<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

final class MessageStore
{

    public function all(): array
    {
        return DB::fetchAll(
            "SELECT id, name, email, message, is_read, created_at
            FROM messages
            ORDER BY created_at DESC"
        );
    }

    public function create(string $name, string $email, string $message): int
    {
        return (int) DB::run(
            "INSERT INTO messages(name, email, message)
            VALUES (:name, :email, :message)
            RETURNING id",
            [':name' => $name, ':email' => $email, ':message' => $message]
        )->fetchColumn();
    }

    public function markRead(int $id): bool
    {
        return DB::execute(
            "UPDATE messages SET is_read = TRUE WHERE id = :id",
            [':id' => $id]
        ) > 0;
    }

    public function delete(int $id): bool
    {
        return DB::execute(
            "DELETE FROM messages WHERE id = :id",
            [":id" => $id]
        ) > 0;
    }


}