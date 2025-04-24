<?php
// Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu
print_r($_POST);
error_log("\$_POST " . print_r($_POST, true));
require_once("culinaryknifeproduct.php");
if (isset($_SESSION['login'])) {
   if (!isset($_POST['productID']) or (!is_numeric($_POST['productID']))) {
      ?>
             <h2>You did not select a valid productID to delete.</h2>
             <a href="index.php?content=list_culinaryknifeproduct">List Product</a>
      <?php
       } else {      
$productID = $_POST['productID'];
$product = CulinaryKnifeProduct::findProduct($productID);
$result = $product->removeProduct();
if ($result)
   echo "<h2>Product $productID removed</h2>\n";
else
   echo "<h2>Sorry, problem removing Product $productID</h2>\n";
       }
} else {
   echo "<H2>Please login first</h2>\n";
}
?>
