<?php

namespace App\Services;

class AuthService
{
    public static function estConnecte(): bool
    {
        return isset($_SESSION['utilisateur_id']);
    }

    public static function connecter(array $utilisateur): void
    {
        $_SESSION['utilisateur_id']   = $utilisateur['id'];
        $_SESSION['utilisateur_nom']  = $utilisateur['nom'];
        $_SESSION['utilisateur_role'] = $utilisateur['role_nom'] ?? null;
        $_SESSION['role_id']          = $utilisateur['role_id'];
    }

    public static function deconnecter(): void
    {
        session_unset();
        session_destroy();
    }

    public static function getUtilisateurId(): ?int
    {
        return $_SESSION['utilisateur_id'] ?? null;
    }

    public static function getRoleNom(): ?string
    {
        return $_SESSION['utilisateur_role'] ?? null;
    }

    public static function exigerConnexion(): void
    {
        if (!self::estConnecte()) {
            header('Location: ' . BASE_URL . 'auth/login');
            exit;
        }
    }
}