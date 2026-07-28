<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/config/config.php';

use App\Core\Router;

$router = new Router();
$router->dispatch();