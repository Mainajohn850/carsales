<?php
// Update these credentials to match your local setup
$DB_HOST = 'localhost';
$DB_NAME = 'secondhand';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $conn = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Database connection error: ' . $e->getMessage());
}
session_start();
?>