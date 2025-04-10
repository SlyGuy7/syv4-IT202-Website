<?php
// Steven Vernikov | 4/10/25 | IT-202-002 | Phase 4 | syv4@njit.edu
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $productID = filter_input(INPUT_POST, "productID", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $productCode = filter_input(INPUT_POST, "productCode", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $productName = filter_input(INPUT_POST, "productName", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $description = filter_input(INPUT_POST, "description", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $bladeMaterial = filter_input(INPUT_POST, "bladeMaterial", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $categoryID = filter_input(INPUT_POST, "categoryID", FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $wholesalePrice = filter_input(INPUT_POST, "wholesalePrice", FILTER_VALIDATE_FLOAT);
    $listPrice = filter_input(INPUT_POST, "listPrice", FILTER_VALIDATE_FLOAT);

    if (!$productID || !$productCode || !$productName || !$description || !$bladeMaterial || !$categoryID || $wholesalePrice === false || $listPrice === false) {
        echo "Error: Please check your input.";
    } else {
        echo "Product Updated Successfully!<br>";
        echo "Product ID: " . htmlspecialchars($productID) . "<br>";
        echo "Product Code: " . htmlspecialchars($productCode) . "<br>";
        echo "Product Name: " . htmlspecialchars($productName) . "<br>";
        echo "Description: " . htmlspecialchars($description) . "<br>";
        echo "Blade Material: " . htmlspecialchars($bladeMaterial) . "<br>";
        echo "Category ID: " . htmlspecialchars($categoryID) . "<br>";
        echo "Wholesale Price: $" . $wholesalePrice . "<br>";
        echo "List Price: $" . $listPrice . "<br>";
    }
}
?>