<?php
// Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu
error_log("\$_POST" . print_r($_POST, true));
include("culinaryknifeProduct.php");
$ProductID = $_POST['productID'];
$Product = CulinaryKnifeProduct::findProduct($ProductID);
$Product->ProductID = $_POST['productID'];
$Product->ProductCode = $_POST['productCode'];
$Product->ProductName = $_POST['productName'];
$Product->Description = $_POST['productDescription'];
$Product->BladeMaterial = $_POST['bladeMaterial'];
$Product->CategoryID = $_POST['categoryID'];
$Product->WholesalePrice = $_POST['wholesalePrice'];
$Product->ListPrice = $_POST['listPrice'];
$result = $Product->updateProduct();
if ($result) {
   echo "<h2>Product $ProductID updated</h2>\n";
} else {
   echo "<h2>Problem updating Product $ProductID</h2>\n";
}

// $product->ProductID = 1000; // Change ID as needed
// $product->ProductCode = "CHFKNPRO";
// $product->ProductName = "Professional 8-inch Chef's Knife";
// $product->Description = "Upgraded chef's knife with better handle grip.";
// $product->BladeMaterial = "Damascus Steel";
// $product->ProductID = 100;
// $product->WholesalePrice = 59.99;
// $product->ListPrice = 89.99;
?>