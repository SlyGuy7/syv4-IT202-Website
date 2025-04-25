<?php
// Steven Vernikov | 4/24/25 | IT-202-002 | Phase 5 | syv4@njit.edu
if (!isset($_REQUEST['productID']) or (!is_numeric($_REQUEST['productID']))) {
?>
 <h2>You did not select a valid productID to view.</h2>
 <a href="index.php?content=list_culinaryknifeproducts">List Products</a>
 <?php
} else {
 $productID = $_REQUEST['productID'];
 $product = CulinaryKnifeProduct::findproduct($productID);
 if ($product) {
 ?>
   <h2>Product ID: <?php echo $product->ProductID; ?></h2>
   <h2>Product Name: <?php echo $product->ProductName; ?></h2>
   <h2>Product Price: <?php echo $product->ListPrice; ?></h2>
   <br>
<?php
 } else {
   echo "<h2>Sorry, product not found.</h2>\n";
 }
}
?>
