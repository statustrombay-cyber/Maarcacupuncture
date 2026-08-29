<?php
/* ============================================================
   MAARC PHP BACKEND — database connection (MySQL or SQLite)
   ============================================================ */
require_once __DIR__ . '/config.php';

function db() {
    static $pdo = null;
    if ($pdo) return $pdo;
    global $DB;
    try {
        if ($DB['engine'] === 'mysql') {
            $dsn = "mysql:host={$DB['host']};dbname={$DB['name']};charset=utf8mb4";
            $pdo = new PDO($dsn, $DB['user'], $DB['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } else {
            $dir = __DIR__ . '/data';
            if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
            $pdo = new PDO('sqlite:' . $dir . '/maarc.db', null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $pdo->exec('PRAGMA busy_timeout = 8000;');
        }
    } catch (Exception $e) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['ok' => false, 'error' => 'Database connection failed: ' . $e->getMessage()]);
        exit;
    }
    return $pdo;
}

/* is the database installed? */
function db_installed() {
    try {
        $pdo = db();
        $pdo->query('SELECT 1 FROM settings LIMIT 1');
        return true;
    } catch (Exception $e) {
        return false;
    }
}

/* small helpers */
function now_ts() { return date('Y-m-d H:i:s'); }
function today_key() { return date('Y-m-d'); }
function esc_($s) {
    return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');
}
function json_out($data) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}
function base_url() {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return $scheme . '://' . $host . $dir;
}
