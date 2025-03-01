<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Culinary Knife Set Inventory</title>
</head>
<body>
    <h1>Welcome to the Culinary Knife Set Inventory Helper</h1>
    <p>Hello, <?php echo $_SESSION['firstName'] . ' ' . $_SESSION['lastName'] . ' (' . $_SESSION['pronouns'] . ')'; ?>!</p>
    <p>You are now logged in and can manage the inventory for the Culinary Knife Set store.</p>
    <p>Use the navigation below to access different features:</p>
    <ul>
        <li><a href="#">View Inventory</a></li>
        <li><a href="#">Add New Products</a></li>
        <li><a href="#">Manage Orders</a></li>
    </ul>
    <p><a href="logout.inc.php">Logout</a></p>
</body>
</html>