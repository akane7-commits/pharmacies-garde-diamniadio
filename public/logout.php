<?php
<<<<<<< HEAD
require_once __DIR__ . '/../src/auth.php';

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}
session_destroy();

=======

session_start();

// Supprimer les variables de session
$_SESSION = [];

// Détruire la session
session_destroy();

// Rediriger vers la connexion
>>>>>>> origin/main
header('Location: login.php');
exit;
