<?php

declare(strict_types=1);

namespace App\Core;

class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $viewPath = dirname(__DIR__) . '/Views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            http_response_code(404);
            exit('View not found: ' . $view);
        }

        require dirname(__DIR__) . '/Views/layouts/main.php';
    }
}

