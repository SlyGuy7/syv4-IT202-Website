<?php
// Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu
error_log("\$_POST " . print_r($_POST, true));
include("culinaryknifecategory.php");
$categoryID = $_POST['categoryID'];
$category = CulinaryKnifeCategory::findCategory($categoryID);
$result = $category->removeCategory();
if ($result)
   echo "<h2>Category $categoryID removed</h2>\n";
else
   echo "<h2>Sorry, problem removing category $categoryID</h2>\n";
?>
