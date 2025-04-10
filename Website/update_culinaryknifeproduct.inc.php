<!-- // Steven Vernikov | 3/26/25 | IT-202-002 | Phase 3 | syv4@njit.edu -->
<?php
error_log("Update \$_POST -- " . print_r($_POST, true));
if (!isset($_POST['culinaryKnifeProductID']) or (!is_numeric($_POST['culinaryKnifeProductID']))) {
?>
   <h2>You did not select a valid ProductID value</h2>
   <a href="index.php?content=list_culinaryknifeproducts">List Products</a>
   <?php
} else {
   $ProductID = $_POST['culinaryKnifeProductID'];
   $Product = CulinaryKnifeProduct::findProduct($ProductID);
   if ($Product) {
   ?>
       <h2>Update Product <?php echo $Product->ProductID; ?></h2><br>
       <form name="Products" action="index.php" method="post">
           <table>
               <tr>
                   <td>ProductID</td>
                   <td><?php echo $Product->ProductID; ?></td>
               </tr>
               <tr>
               <td>Name</td>
                   <td><input type="text" name="ProductName" value="<?php echo $Product->ProductName; ?>"></td>
               </tr>
               <tr>
                   <td>Category ID</td>
               <td><input type="text" name="CategoryID" value="<?php echo $Product->CategoryID; ?>"></td>
               </tr>
               <tr>
                   <td>List Price</td>
                 <td><input type="text" name="ListPrice" value="<?php echo $Product->ListPrice; ?>"></td>
               </tr>
                <tr>
                     <td>Product Code</td>
                     <td><input type="text" name="ProductCode" value="<?php echo $Product->ProductCode; ?>"></td>
                </tr>
                <tr>
                     <td>Description</td>
                     <td><input type="text" name="ProductDescription" value="<?php echo $Product->Description; ?>"></td>
                </tr>
                <tr>
                     <td>Blade Material</td>
                     <td><input type="text" name="BladeMaterial" value="<?php echo $Product->BladeMaterial; ?>"></td>
                </tr>
                <tr>
                     <td>Wholesale Price</td>
                     <td><input type="text" name="WholesalePrice" value="<?php echo $Product->WholesalePrice; ?>"></td>
                </tr>
           </table><br><br>
           <input type="submit" name="answer" value="Update Product">
           <input type="submit" name="answer" value="Cancel">
           <input type="hidden" name="ProductID" value="<?php echo $ProductID; ?>">
           <input type="hidden" name="content" value="change_culinaryknifeproduct">
           
       </form>
   <?php
   } else {
    ?>
        <h2>Sorry, Product <?php echo $ProductID; ?> not found</h2>
        <a href="index.php?content=list_culinaryknifeproducts">List Products</a>
 <?php
    }
 }
 ?> 