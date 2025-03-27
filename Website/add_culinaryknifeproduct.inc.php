<?php
// Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu
// include("culinaryknifeproduct.php");
// if (isset($_SESSION['login'])) {
   $productID = filter_input(INPUT_POST, 'productID', FILTER_VALIDATE_INT);
   if ((trim($productID) == '') or (!is_int($productID))) {
       echo "<h2>Sorry, you must enter a valid product ID number</h2>\n";
   } else {
       $productCode = htmlspecialchars($_POST['productCode']);
       $productName = htmlspecialchars($_POST['productName']);
        $productDescription = htmlspecialchars($_POST['productDescription']);
        $bladeMaterial = htmlspecialchars($_POST['bladeMaterial']);
        $categoryID = htmlspecialchars($_POST['categoryID']);
        $wholesalePrice = htmlspecialchars($_POST['wholesalePrice']);
        $listPrice = htmlspecialchars($_POST['listPrice']);
       $product = new CulinaryKnifeProduct($productID, $productCode, $productName, $productDescription, $bladeMaterial, $categoryID, $wholesalePrice, $listPrice, null);
       $result = $product->save();
       if ($result)
           echo "<h2>New product #$productID successfully added</h2>\n";
       else
           echo "<h2>Sorry, there was a problem adding that product</h2>\n";
   }
// } else {
//    echo "<h2>Please log in first</h2>\n";
// }
?>
