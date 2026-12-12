<?php

namespace App\Core;

class Controller
{
    protected function view(string $viewName, array $data = []): void
    {
        extract($data);
        $file = __DIR__ . "/../Views/{$viewName}.php";

        if (file_exists($file)) {
            require $file;
        } else {
            die("View not found: {$viewName}");
        }
    }

    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }
}