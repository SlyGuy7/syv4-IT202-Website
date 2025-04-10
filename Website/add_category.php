<?php
// Steven Vernikov | 4/10/25 | IT-202-002 | Phase 4 | syv4@njit.edu
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $categoryID = filter_input(INPUT_POST, "categoryID", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    echo "Category ID: " . htmlspecialchars($categoryID);
}
?>
