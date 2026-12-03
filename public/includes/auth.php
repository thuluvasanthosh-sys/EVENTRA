<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!defined('BASE_URL')) {
    $__dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    $__dir = preg_replace('#/(user|admin)$#', '', $__dir);
    if ($__dir === '/' || $__dir === null) { $__dir = ''; }
    define('BASE_URL', $__dir);
}

function u($path = '') {
    if ($path === '' || $path[0] !== '/') { $path = '/' . $path; }
    return BASE_URL . $path;
}

function avatar_html($user, $size = 44) {
    $name = trim($user['name'] ?? '?');
    $initial = strtoupper(mb_substr($name, 0, 1));
    $pic = $user['profile_pic'] ?? '';
    $style = "width:{$size}px;height:{$size}px;border-radius:50%;object-fit:cover;display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:" . max(12, (int)($size * 0.42)) . "px;color:#fff;background:linear-gradient(135deg,#ff5e8a,#a855f7);flex-shrink:0;overflow:hidden;border:2px solid rgba(255,255,255,.12)";
    if ($pic) {
        $src = u('/uploads/avatars/' . $pic);
        return '<img src="' . htmlspecialchars($src) . '" alt="avatar" style="' . $style . '">';
    }
    return '<span style="' . $style . '">' . htmlspecialchars($initial) . '</span>';
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    if (!current_user()) {
        header('Location: ' . u('/login.php'));
        exit;
    }
}

function require_role($role) {
    require_login();
    if (current_user()['role'] !== $role) {
        header('Location: ' . u('/index.php'));
        exit;
    }
}

function flash($key, $value = null) {
    if ($value === null) {
        $v = $_SESSION['flash'][$key] ?? null;
        unset($_SESSION['flash'][$key]);
        return $v;
    }
    $_SESSION['flash'][$key] = $value;
}

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function generate_code($len = 8) {
    return strtoupper(substr(bin2hex(random_bytes($len)), 0, $len));
}
