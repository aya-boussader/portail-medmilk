<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Utilisateur;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function login(): void
    {
        if ($this->isPost()) {
            $email = $this->input('email');
            $motDePasse = $this->input('mot_de_passe');

            $utilisateurModel = new Utilisateur();
            $utilisateur = $utilisateurModel->authentifier($email, $motDePasse);

            if ($utilisateur) {
                $utilisateurComplet = $utilisateurModel->getById($utilisateur['id']);
                AuthService::connecter($utilisateurComplet);

                $next = $_SESSION['next_url'] ?? 'dashboard';
                unset($_SESSION['next_url']);
                $this->redirect($next);
                return;
            }

            $this->render('auth/login', ['erreur' => 'Email ou mot de passe incorrect']);
            return;
        }

        $this->render('auth/login');
    }

    public function logout(): void
    {
        AuthService::deconnecter();
        $this->redirect('auth/login');
    }

    public function relogin(): void
    {
        $next = $_GET['next'] ?? 'dashboard';
        $uid = isset($_GET['uid']) ? (int) $_GET['uid'] : null;

        // Déjà connecté avec le compte concerné par le lien -> accès direct, pas de reconnexion
        if (AuthService::estConnecte() && $uid !== null && AuthService::getUtilisateurId() === $uid) {
            $this->redirect($next);
            return;
        }

        // Sinon (pas connecté, ou connecté avec un autre compte) -> on force une vraie connexion
        unset(
            $_SESSION['utilisateur_id'],
            $_SESSION['utilisateur_nom'],
            $_SESSION['utilisateur_role'],
            $_SESSION['role_id']
        );

        $_SESSION['next_url'] = $next;
        $this->redirect('auth/login');
    }
}