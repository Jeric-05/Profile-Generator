<?php
$host = 'localhost';
$dbname = 'coronel_db';
$user = 'postgres';
$pass = 'foods143';
$schema = 'db_oop';

try {
    $pdo = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("SET search_path TO $schema");
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>