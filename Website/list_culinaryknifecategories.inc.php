<!-- Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu -->
<script language="javascript">
   function listbox_dblclick() {
       document.culinaryknifecategories.displaycategory.click()
   }
   function button_click(target) {
       var userConfirmed = true;
       if (target == 1) {
           userConfirmed = confirm("Are you sure you want to remove this category?");
       }
       if (userConfirmed) {
           if (target == 0) culinaryknifecategories.action = "index.php?content=displayculinaryknifecategory";
           if (target == 1) culinaryknifecategories.action = "index.php?content=remove_culinaryknifecategory";
           if (target == 2) culinaryknifecategories.action = "index.php?content=update_culinaryknifecategory";
       } else {
           alert("Action canceled.");
       }
   }
</script>
<h2>Select Category</h2>
<form name="culinaryknifecategories" method="post">
   <select ondblclick="listbox_dblclick()" name="categoryID" size="20">
      <?php
  // include("culinaryknifecategory.php");
   $categories = CulinaryKnifeCategory::getCategories();
   foreach($categories as $category) {
      $categoryID = $category->categoryID;
      $name = $categoryID . " - " . $category->categoryCode . ", " . $category->categoryName;
      echo  "<option value=\"$categoryID\">$name</option>\n";
}
?>
   </select>
   <br>
   <input type="submit" onClick="button_click(0)" name="displaycategory" value="View Category">
   <input type="submit" onClick="button_click(1)" name="deletecategory" value="Delete Category">
   <input type="submit" onClick="button_click(2)" name="updatecategory" value="Update Category">
</form>
