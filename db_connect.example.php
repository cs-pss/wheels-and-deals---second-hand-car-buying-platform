<?php

$host = 'localhost';
$db = 'car';
$user = 'postgres';
$pass = 'YOUR_POSTGRES_PASSWORD';
$port = '5432';

$dsn = "pgsql:host=$host;port=$port;dbname=$db";

try {
    $conn = new PDO($dsn, $user, $pass);

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

?>