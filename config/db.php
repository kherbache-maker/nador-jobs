<?php
/**
 * Database connection (PDO / MySQL)
 * NOTE for InfinityFree FTP: Keep your live hosting credentials on the server
 * and do NOT overwrite config/db.php when uploading updates via FTP.
 */

$host   = 'localhost';
$dbname = 'nador_jobs';
$user   = 'root';
$pass   = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $erreur) {
    error_log('Nador Jobs DB connection error: ' . $erreur->getMessage());
    http_response_code(503);
    die('Service temporairement indisponible / الخدمة غير متوفرة مؤقتاً / Service temporarily unavailable.');
}
