<?php
// Appointment storage. Credentials live outside the website folder (see secrets.example.php).

const APPT_STATUSES = ['new', 'confirmed', 'closed'];

function secret(string $key): string {
    static $s = null;
    if ($s === null) {
        $file = getenv('SSR_SECRETS') ?: dirname(__DIR__, 2) . '/ssr-secrets.php';
        $s = @is_file($file) ? (array)require $file : [];
    }
    return (string)($s[$key] ?? '');
}

/** Shared connection; creates the tables on first use. Throws when the database is not set up. */
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    if (!secret('db_name')) throw new RuntimeException('Database is not configured');
    $pdo = new PDO('mysql:host=' . (secret('db_host') ?: 'localhost') . ';dbname=' . secret('db_name') . ';charset=utf8mb4',
        secret('db_user'), secret('db_pass'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    $pdo->exec("CREATE TABLE IF NOT EXISTS appointments (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        name VARCHAR(100) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        department VARCHAR(80) NOT NULL DEFAULT '',
        preferred_date DATE NULL,
        message VARCHAR(1000) NOT NULL DEFAULT '',
        lang CHAR(2) NOT NULL DEFAULT 'en',
        status ENUM('new','confirmed','closed') NOT NULL DEFAULT 'new',
        ip_hash CHAR(64) NOT NULL,
        INDEX (status, id),
        INDEX (ip_hash, created_at)
    ) DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS login_failures (
        ip_hash CHAR(64) NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX (ip_hash, created_at)
    )");
    return $pdo;
}

function ip_hash(): string { return hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . secret('db_pass')); }
