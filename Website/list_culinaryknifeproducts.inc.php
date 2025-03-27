<!-- // Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu -->
<h2>Select product</h2>
<form name="products" method="post">
   <select name="productID" size="20">
      <?php
  // include("culinaryknifeproduct.php");
   $products = CulinaryKnifeProduct::getProducts();
   foreach($products as $product) {
      $productID = $product->ProductID;
      $name = $productID . " - " . $product->ProductCode . ", " . $product->ProductName . ", " . $product->ListPrice;
      echo  "<option value=\"$productID\">$name</option>\n";
}
?>
   </select>
</form>
