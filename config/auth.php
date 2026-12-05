<?php
// Session + garde d'accès commune à toutes les pages
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}
require_once __DIR__ . '/connexion.php';
require_once __DIR__ . '/site.php';

define('BASE_URL', '/EduckHECM');

function aller_a(string $chemin): void {
    header('Location: ' . BASE_URL . $chemin);
    exit();
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_champ(): string {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_valide(): bool {
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

function normaliser_matricule(string $m): string {
    return strtoupper(preg_replace('/\s+/', '', trim($m)));
}

// Vérifie à CHAQUE requête que le compte existe toujours et n'est pas suspendu
function utilisateur_courant(): ?array {
    global $connexion;
    if (empty($_SESSION['utilisateur_id'])) return null;
    $r = $connexion->prepare("SELECT id, nom, role, permissions, statut FROM utilisateurs WHERE id = ?");
    $r->execute([$_SESSION['utilisateur_id']]);
    $u = $r->fetch();
    if (!$u || $u['statut'] !== 'actif') {
        $_SESSION = [];
        session_destroy();
        return null;
    }
    return $u;
}

// Toute page protégée appelle cette fonction en premier
function exiger_connexion(): array {
    $u = utilisateur_courant();
    if (!$u) aller_a('/pages/connexion.php');
    return $u;
}

function exiger_admin(?string $permission = null): array {
    $u = exiger_connexion();
    if ($u['role'] !== 'admin') { http_response_code(403); aller_a('/index.php'); }
    if ($permission !== null && !in_array($permission, explode(',', $u['permissions']), true)) {
        http_response_code(403);
        exit('Accès refusé : permission « ' . htmlspecialchars($permission) . ' » requise.');
    }
    return $u;
}
function a_permission(array $u, string $p): bool {
    return $u['role'] === 'admin' && in_array($p, explode(',', $u['permissions']), true);
}
