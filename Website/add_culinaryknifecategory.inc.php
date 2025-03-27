<?php
// Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu
// include("culinaryknifecategory.php");
// if (isset($_SESSION['login'])) {
   $categoryID = filter_input(INPUT_POST, 'categoryID', FILTER_VALIDATE_INT);
   if ((trim($categoryID) == '') or (!is_int($categoryID))) {
       echo "<h2>Sorry, you must enter a valid category ID number</h2>\n";
   } else {
       $categoryCode = htmlspecialchars($_POST['categoryCode']);
       $categoryName = htmlspecialchars($_POST['categoryName']);
       $AisleNumber = htmlspecialchars($_POST['AisleNumber']);
       $category = new CulinaryKnifeCategory($categoryID, $categoryCode, $categoryName, $AisleNumber, null);
       $result = $category->save();
       if ($result)
           echo "<h2>New Category #$categoryID successfully added</h2>\n";
       else
           echo "<h2>Sorry, there was a problem adding that category</h2>\n";
   }
// } else {
//    echo "<h2>Please log in first</h2>\n";
// }
?>