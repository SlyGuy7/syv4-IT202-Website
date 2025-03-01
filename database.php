<?php
// database.php

$host = 'sql.njit.edu'; // Replace with your NJIT MySQL server host
$dbname = 'CulinaryKnifeSetManagers'; // Replace with your database name
$username = 'syv4'; // Replace with your NJIT MySQL username
$password = '***REMOVED***'; // Replace with your NJIT MySQL password

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>