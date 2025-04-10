<?php
// Steven Vernikov | 4/10/25 | IT-202-002 | Phase 4 | syv4@njit.edu
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
    } else {
        echo "Valid email: " . htmlspecialchars($email);
    }
}
?>
