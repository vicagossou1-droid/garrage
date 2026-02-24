<?php
/**
 * Configuration de la base de données et initialisation de la connexion.
 */
$host     = getenv('DB_HOST') ?: "localhost";
$port     = getenv('DB_PORT') ?: 3306;
$username = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASSWORD') ?: "";
$db       = getenv('DB_NAME') ?: "ma_bibliothèque";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = mysqli_connect($host, $username, $password, $db, $port);
if (!$conn) {
    die("La connexion a échoué : " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

if (!defined('BASE_URL')) {
    define('BASE_URL', getenv('BASE_URL') ?: '/');
}
?>
