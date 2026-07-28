<?php

namespace App\Core;

class Router
{
    public function dispatch(): void
    {
        $url = isset($_GET['url']) ? trim($_GET['url'], '/') : '';
        $segments = $url === '' ? [] : explode('/', $url);

        $controllerName = !empty($segments[0]) ? ucfirst($segments[0]) : 'Home';
        $action = !empty($segments[1]) ? $segments[1] : 'index';
        $params = array_slice($segments, 2);

        $controllerClass = 'App\\Controllers\\' . $controllerName . 'Controller';

        if (!class_exists($controllerClass)) {
            http_response_code(404);
            die("Page introuvable (contrôleur {$controllerName} inexistant)");
        }

        $controller = new $controllerClass();

        if (!method_exists($controller, $action)) {
            http_response_code(404);
            die("Action introuvable : {$action}");
        }

        call_user_func_array([$controller, $action], $params);
    }
}