<!-- Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu -->
<h2>Select Category</h2>
<form name="categories" method="post">
   <select name="categoryID" size="20">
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
</form>
