<?php
// Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu
error_log("\$_POST" . print_r($_POST, true));
require_once("culinaryknifecategory.php");
if (isset($_SESSION['login'])) {
// include("culinaryknifecategory.php");
$categoryID = $_POST['categoryID'];
   $answer = $_POST['answer'];
   if ($answer == "Update Category") {
$categoryID = $_POST['categoryID'];
$category = CulinaryKnifeCategory::findCategory($categoryID);
$category->categoryID = $_POST['categoryID'];
$category->categoryCode = $_POST['categoryCode'];
$category->categoryName = $_POST['categoryName'];
$category->AisleNumber = isset($_POST['AisleNumber']) && is_numeric($_POST['AisleNumber']) ? $_POST['AisleNumber'] : null;
$result = $category->updateCategory();
if ($result) {
   echo "<h2>Category $categoryID updated</h2>\n";
} else {
   echo "<h2>Problem updating category $categoryID</h2>\n";
}
} else {
   echo "<h2>Update Canceled for category $categoryID</h2>\n";
}
} else {
echo "<h2>Please login first</h2>\n";
}
?>
