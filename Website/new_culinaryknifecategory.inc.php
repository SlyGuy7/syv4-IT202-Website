<!-- // Steven Vernikov | 3/26/25 | IT-202-002 | Phase 3 | syv4@njit.edu -->
<h2>Enter New Category Information</h2>
<form name="new_culinaryknifecategory" action="index.php" method="post">
   <table cellpadding="1" border="0">
       <tr>
           <td>Category ID:</td>
           <td><input type="number" name="categoryID" size="4" min="100" max="999" required></td>
       </tr>
       <tr>
           <td>Category Code:</td>
           <td><input type="text" name="categoryCode" size="20" placeholder="XXX" minlength="3" required></td>
       </tr>
       <tr>
           <td>Category Name:</td>
           <td><input type="text" name="categoryName" size="50" required></td>
       </tr>
       <tr>
    <td><label for="AisleNumber">Aisle Number:</label></td>
    <td><input type="text" id="AisleNumber" name="AisleNumber" /></td>
</tr>
   </table><br>
   <input type="submit" value="Submit New Category">
   <input type="hidden" name="content" value="add_culinaryknifecategory">
</form>
