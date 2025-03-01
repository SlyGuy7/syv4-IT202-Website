<?php
session_start();
require 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch user from the database
    $stmt = $conn->prepare("SELECT * FROM CulinaryKnifeSetManagers WHERE emailAddress = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && hash('sha256', $password) === $user['password']) {
        // Login successful
        $_SESSION['login'] = true;
        $_SESSION['emailAddress'] = $user['emailAddress'];
        $_SESSION['firstName'] = $user['firstName'];
        $_SESSION['lastName'] = $user['lastName'];
        $_SESSION['pronouns'] = $user['pronouns'];
        header("Location: main.inc.php");
        exit();
    } else {
        // Login failed
        header("Location: index.php?error=incorrect");
        exit();
    }
}
?>