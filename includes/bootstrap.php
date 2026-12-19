<?php
/**
 * Nador Jobs - Core Bootstrap (Session, Security, Base URL, Flash, Translations)
 */

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => $isHttps,
    ]);
    session_start();
}

require_once __DIR__ . '/lang.php';

// Trigger language detection early so cookie/session is set before output
nj_lang();

function e(?string $value): string {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function nj_base_url(): string {
    static $base = null;
    if ($base !== null) {
        return $base;
    }

    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = dirname($script);
    $folder = basename($dir);

    if (in_array($folder, ['auth', 'student', 'company'], true)) {
        $dir = dirname($dir);
    }

    $dir = rtrim(str_replace('\\', '/', $dir), '/');
    $base = ($dir === '/' || $dir === '.') ? '' : $dir;
    return $base;
}

function nj_url(string $path = ''): string {
    $path = ltrim($path, '/');
    $base = nj_base_url();
    return $base . '/' . $path;
}

function nj_csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function nj_csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . e(nj_csrf_token()) . '">';
}

function nj_verify_csrf(): bool {
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function nj_set_flash(string $type, string $message): void {
    $_SESSION['flash'] = [
        'type'    => $type, // 'success', 'error', 'warning', 'info'
        'message' => $message,
    ];
}

function nj_get_flash(): ?array {
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function nj_require_role(string $role): void {
    if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== $role) {
        header('Location: ' . nj_url('auth/login.php'));
        exit;
    }
}

function nj_format_date(?string $dateStr): string {
    if (!$dateStr) {
        return '';
    }
    $ts = strtotime($dateStr);
    if ($ts === false) {
        return e($dateStr);
    }
    return date('d/m/Y', $ts);
}
