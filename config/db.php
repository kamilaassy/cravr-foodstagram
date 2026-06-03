<?php
// config/db.php
define('DB_HOST',    'localhost');
define('DB_NAME',    'your_db_name');
define('DB_USER',    'your_db_user');
define('DB_PASS',    'your_password');
define('DB_CHARSET', 'utf8mb4');

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$script   = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
define('BASE_URL',   $protocol . '://' . $host . $script);
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');

try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET),
        DB_USER, DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('<div style="font-family:sans-serif;padding:2rem;background:#1C1C1C;color:#D4A017;min-height:100vh">'
      . '<h2>⚠️ Database Error</h2>'
      . '<p style="color:#aaa">Check <code>config/db.php</code> and make sure MySQL is running.</p>'
      . '<p style="color:#666;font-size:12px">' . htmlspecialchars($e->getMessage()) . '</p></div>');
}
