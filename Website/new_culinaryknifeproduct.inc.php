<!-- // Steven Vernikov | 3/26/25 | IT-202-002 | Phase 3 | syv4@njit.edu -->
<h2>Enter New Product Information</h2>
<form name="newproduct" action="index.php" method="post">
   <table cellpadding="1" border="0">
       <tr>
           <td>Product ID:</td>
           <td><input type="number" name="productID" size="4" min="100" max="999" required></td>
       </tr>
       <tr>
           <td>Product Code:</td>
           <td><input type="text" name="productCode" size="20" placeholder="XXX" minlength="3" required></td>
       </tr>
       <tr>
           <td>Product Name:</td>
           <td><input type="text" name="productName" size="50" required></td>
       </tr>
       <tr>
           <td>Product Description:</td>
           <td><input type="text" name="productDescription" size="50" required></td>
       </tr>
       <tr>
           <td>Blade Material:</td>
           <td><input type="text" name="bladeMaterial" size="50" required></td>
       </tr>
       <tr>
           <td>Category ID:</td>
           <td><input type="number" name="categoryID" size="4" required></td>
       </tr>
       <tr>
           <td>Wholesale Price:</td>
           <td><input type="number" name="wholesalePrice" step="0.01" required></td>
       </tr>
       <tr>
           <td>List Price:</td>
           <td><input type="number" name="listPrice" step="0.01" required></td>
       </tr>
   </table><br>
   <input type="submit" value="Submit New Product">
   <input type="hidden" name="content" value="add_culinaryknifeproduct">
</form>