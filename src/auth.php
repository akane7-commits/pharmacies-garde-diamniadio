<?php
/**
 * Gestion de l'authentification, des sessions, des rôles et de la protection CSRF.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Retourne (et génère si besoin) le jeton CSRF de la session courante.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Retourne un champ input hidden contenant le jeton CSRF.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Vérifie la validité du jeton CSRF envoyé en POST.
 */
function csrf_verify(): bool
{
    if (empty($_POST['csrf_token']) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
}

/**
 * Indique si un utilisateur est connecté.
 */
function est_connecte(): bool
{
    return !empty($_SESSION['utilisateur']);
}

/**
 * Retourne les informations de l'utilisateur connecté ou null.
 */
function utilisateur_actuel(): ?array
{
    return $_SESSION['utilisateur'] ?? null;
}

/**
 * Redirige vers login.php si l'utilisateur n'est pas connecté.
 */
function exiger_connexion(): void
{
    if (!est_connecte()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Exige que l'utilisateur connecté possède l'un des rôles autorisés.
 *
 * @param string|array $roles Rôle ou liste de rôles autorisés.
 */
function exiger_role(string|array $roles): void
{
    exiger_connexion();
    $rolesAutorises = is_array($roles) ? $roles : [$roles];
    $roleActuel = $_SESSION['utilisateur']['role'] ?? '';

    if (!in_array($roleActuel, $rolesAutorises, true)) {
        http_response_code(403);
        die('Accès refusé : vous n\'avez pas les droits nécessaires pour accéder à cette page.');
    }
}

/**
 * Enregistre un message flash en session.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Récupère et supprime le message flash en session.
 */
function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
