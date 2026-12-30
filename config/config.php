
<?php

$host = "sql113.infinityfree.com";
$dbname = "if0_43104682_phpblog";
$username = "if0_43104682";
$password = "Lve1D6S01x1zLDs";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    die("Database connection failed.");
}
