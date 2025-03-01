<?php
session_start();
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: main.inc.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Culinary Knife Set Inventory</title>
</head>
<body>
    <h1>Welcome to the Culinary Knife Set Inventory System</h1>
    <p>Please log in to access the inventory management tools.</p>
    <?php
    if (isset($_GET['error']) && $_GET['error'] === 'incorrect') {
        echo '<p style="color: red;">Sorry, your login credentials are incorrect. Please try again.</p>';
    }
    ?>
    <form action="validate.inc.php" method="POST">
        <label for="email">Email Address:</label>
        <input type="email" id="email" name="email" required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>