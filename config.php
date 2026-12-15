<?php
// ---------- Database settings (edit these) ----------
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'student_portal');
define('SESSION_TIMEOUT', 1800); // 30 minutes of inactivity

// ---------- Session (secure cookie settings) ----------
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => !empty($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
    session_unset();
    session_destroy();
    session_start();
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Session expired. Please log in again.'];
}
$_SESSION['last_activity'] = time();

// ---------- Database connection ----------
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $db->set_charset('utf8mb4');
} catch (Exception $e) {
    error_log($e->getMessage());
    die('Database connection failed. Please contact the administrator.');
}

// ---------- Helpers ----------
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function redirect($url) { header("Location: $url"); exit; }

function flash($type, $msg) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }

function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check() {
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) {
        http_response_code(403);
        die('Invalid request (CSRF check failed).');
    }
}

function is_logged_in() { return isset($_SESSION['user_id']); }
function is_admin()     { return ($_SESSION['role'] ?? '') === 'admin'; }

function require_login() {
    if (!is_logged_in()) { flash('error', 'Please log in first.'); redirect('login.php'); }
}
function require_admin() {
    require_login();
    if (!is_admin()) { http_response_code(403); die('Access denied: administrators only.'); }
}
