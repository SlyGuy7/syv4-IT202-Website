<!-- // Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu -->
<script language="javascript">
   function listbox_dblclick() {
       document.culinaryknifeproducts.displayproduct.click()
   }
   function button_click(target) {
       var userConfirmed = true;
       if (target == 1) {
           userConfirmed = confirm("Are you sure you want to remove this product?");
       }
       if (userConfirmed) {
           if (target == 0) culinaryknifeproducts.action = "index.php?content=displayculinaryknifeproduct";
           if (target == 1){
            // console.log("Was clicked");
            culinaryknifeproducts.action = "index.php?content=remove_culinaryknifeproduct";
           } 
           if (target == 2) culinaryknifeproducts.action = "index.php?content=update_culinaryknifeproduct";
       } else {
           alert("Action canceled.");
       }
   }
</script>
<h2>Select Product</h2>
<form name="culinaryknifeproducts" method="post">
   <select ondblclick="listbox_dblclick()" name="productID" size="20">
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
   <br>
   <input type="submit" onClick="button_click(0)" name="displayproduct" value="View Product">
   <input type="submit" onClick="button_click(1)" name="deleteproduct" value="Delete Product">
   <input type="submit" onClick="button_click(2)" name="updateproduct" value="Update Product">
</form>
