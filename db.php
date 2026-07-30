<?php
// Database connection settings for XAMPP (default MySQL user "root", no password)
$host   = "localhost";
$user   = "root";
$pass   = "";
$dbname = "uni";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    die("Database connection failed. Make sure MySQL is running in XAMPP and the "
        . "'uni' database has been imported (see schema.sql). Error: " . $e->getMessage());
}
?>
