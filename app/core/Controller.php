<?php

namespace App\Core;

abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        extract($data);

        $viewFile = VIEWS_PATH . $view . '.php';
        if (!file_exists($viewFile)) {
            die("Vue introuvable : {$view}");
        }

        require VIEWS_PATH . 'layouts/header.php';
        require $viewFile;
        require VIEWS_PATH . 'layouts/footer.php';
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }

    protected function isPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    protected function input(string $key, $default = null)
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }
}