<table width="100%" cellpadding="3">
   <?php
   // Steven Vernikov | 3/26/25 | IT-202-002 | Phase 3 | syv4@njit.edu
   if (!isset($_SESSION['login'])) {
   ?>
       <tr>
           <td>
              <!-- <hr /> -->
           </td>
       </tr>
   <?php
   } else {
       echo "<td><h3>Welcome, {$_SESSION['login']}</h3></td>\n";
   ?>
       <tr>
           <td><img src="images/home.png" alt="Home Icon" width="12" height="12">&nbsp;
               <a href="index.php"><strong>Home</strong></a></td>
       </tr>
       <tr>
           <td><img src="images/categories.png" alt="Categories Icon" width="12" height="12">&nbsp;
               <strong>Categories</strong></td>
       </tr>
       <tr>
           <td>&nbsp;&nbsp;&nbsp;<a href="index.php?content=list_culinaryknifecategories">
                   <strong>List Categories</strong></a></td>
       </tr>
       <tr>
           <td>&nbsp;&nbsp;&nbsp;<a href="index.php?content=new_culinaryknifecategory">
                   <strong>Add New Category</strong></a></td>
       </tr>
       <tr>
           <td><img src="images/items.png" alt="Items Icon" width="12" height="12">&nbsp;
               <strong>Products</strong></td>
       </tr>
       <tr>
           <td>&nbsp;&nbsp;&nbsp;<a href="index.php?content=list_culinaryknifeproducts">
                   <strong>List Products</strong></a></td>
       </tr>
       <tr>
           <td>&nbsp;&nbsp;&nbsp;<a href="index.php?content=new_culinaryknifeproduct">
                   <strong>Add New Product</strong></a></td>
       </tr>
       <tr>
           <td>
               <hr />
           </td>
       </tr>
       <tr>
           <td><a href="index.php?content=logout">
                   <img src="images/logout.png" alt="Logout Icon" width="12" height="12"></a>&nbsp;
               <a href="index.php?content=logout">
                   <strong>Logout</strong></a></td>
       </tr>
       <tr>
           <td>&nbsp;</td>
       </tr>
       <tr>
           <td>
               <form action="index.php" method="post">
                   <label>Search for Product:</label><br>
                   <input type="text" name="culinaryKnifeProductID" size="14" />
                   <input type="submit" value="find" />
                   <input type="hidden" name="content" value="update_culinaryknifeproduct" />
               </form>
           </td>
       </tr>
       <tr>
           <td>
               <form action="index.php" method="post">
                   <label>Search for Category:</label><br>
                   <input type="text" name="categoryID" size="14" />
                   <input type="submit" value="find" />
                   <input type="hidden" name="content" value="displayculinaryknifecategory" />
               </form>
           </td>
       </tr>
   <?php
   }
   ?>
</table>
