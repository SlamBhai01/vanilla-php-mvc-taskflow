<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class Task
{
    public static function all(): array
    {
        return Database::connect()
            ->query("SELECT * FROM tasks ORDER BY id DESC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function create(string $title): void
    {
        $stmt = Database::connect()->prepare("INSERT INTO tasks (title) VALUES (:title)");
        $stmt->execute(['title' => $title]);
    }

    public static function toggle(int $id): void
    {
        $stmt = Database::connect()->prepare("UPDATE tasks SET status = NOT status WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public static function delete(int $id): void
    {
        $stmt = Database::connect()->prepare("DELETE FROM tasks WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}