<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\AuthService;

class HomeController extends Controller
{
    public function index(): void
    {
        if (AuthService::estConnecte()) {
            $this->redirect('dashboard');
            return;
        }

        $this->render('home/index');
    }
}