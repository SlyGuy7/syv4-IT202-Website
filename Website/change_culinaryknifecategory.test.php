<?php
// Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu
error_log("\$_POST" . print_r($_POST, true));
include("culinaryknifecategory.php");
$categoryID = $_POST['categoryID'];
$category = CulinaryKnifeCategory::findCategory($categoryID);
$category->categoryID = $_POST['categoryID'];
$category->categoryCode = $_POST['categoryCode'];
$category->categoryName = $_POST['categoryName'];
$category->AisleNumber = $_POST['AisleNumber'];
$result = $category->updateCategory();
if ($result) {
   echo "<h2>Category $categoryID updated</h2>\n";
} else {
   echo "<h2>Problem updating category $categoryID</h2>\n";
}
?>
