<?php
// Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu
error_log("\$_POST " . print_r($_POST, true));
include("culinaryknifeproduct.php");
$productID = $_POST['productID'];
$product = CulinaryKnifeProduct::findProduct($productID);
$result = $product->removeProduct();
if ($result)
   echo "<h2>Product $productID removed</h2>\n";
else
   echo "<h2>Sorry, problem removing Product $productID</h2>\n";
?>
