<?php

session_start();

// Détection automatique de l'URL de base (fonctionne en localhost ET en réseau)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST']; // récupère automatiquement l'adresse utilisée (localhost:8080 OU 192.168.3.20:8080)
define('BASE_URL', $protocol . $host . '/portail-medmilk/public/');define('ROOT_PATH', dirname(__DIR__));
define('PROJECT_ROOT', dirname(ROOT_PATH));
define('VIEWS_PATH', ROOT_PATH . '/views/');
define('STORAGE_PATH', PROJECT_ROOT . '/storage/');

// Configuration SMTP Office 365 (compte de service fourni par Khalil)
define('SMTP_HOST', 'smtp.office365.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'a.boussader@medmilk.ma');
define('SMTP_PASS', 'ABbm@-2026');
define('SMTP_FROM_NAME', 'Portail de validation MEDMILK');