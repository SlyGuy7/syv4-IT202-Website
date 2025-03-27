<?php
// Steven Vernikov | 3/26/25 | IT-202-002 | Phase 3 | syv4@njit.edu
if (!isset($_REQUEST['categoryID']) or (!is_numeric($_REQUEST['categoryID']))) {
?>
 <h2>You did not select a valid categoryID to view.</h2>
 <a href="index.php?content=list_culinaryknifecategories">List Categories</a>
 <?php
} else {
 $categoryID = $_REQUEST['categoryID'];
 $category = CulinaryKnifeCategory::findCategory($categoryID);
 if ($category) {
   echo $category;
   $products = CulinaryKnifeProduct::getProductByCategory($categoryID);
   if ($products) {
 ?>
     <br><br> 
     <b>Products:</b><br>
     <table>
       <tr>
         <th>Product</th>
         <th>Name</th>
         <th>Price</th>
       </tr>
       <?php
       $producttotal = 0;
       foreach ($products as $product) {
       ?>
         <tr>
           <td><?php echo $product->ProductID; ?></td>
           <td><?php echo $product->ProductName; ?></td>
           <td><?php echo $product->ListPrice; ?></td>
         </tr>
       <?php
       }
       ?>
     </table>
   <?php
   } else {
     echo "<h2>There are no products for this category</h2>\n";
   }
 } else {
    echo "<h2>Sorry, category $categoryID not found</h2>\n";
}
}
?>