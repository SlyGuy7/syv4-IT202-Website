<?php
// Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu
error_log("Change \$_POST - " . print_r($_POST, true));
// include("culinaryknifeProduct.php");
require_once("culinaryknifeproduct.php"); 
if (isset($_SESSION['login'])) {
   $ProductID = $_POST['ProductID'];
if (isset($_POST['answer']) and $_POST['answer'] == 'Update Product') {
   //$ProductID = $_POST['ProductID'];
   $answer = $_POST['answer'];
   if ($answer == "Update Product") {
      $Product = CulinaryKnifeProduct::findProduct($ProductID);
      $Product->ProductID = $_POST['ProductID'];
      $Product->ProductCode = $_POST['ProductCode'];
      $Product->ProductName = $_POST['ProductName'];
      $Product->Description = $_POST['ProductDescription'];
      $Product->BladeMaterial = $_POST['BladeMaterial'];
      $Product->CategoryID = $_POST['CategoryID'];
      $Product->WholesalePrice = $_POST['WholesalePrice'];
      $Product->ListPrice = $_POST['ListPrice'];
      $result = $Product->updateProduct();
      if ($result) {
         echo "<h2>Product $ProductID updated</h2>\n";
      } else {
         echo "<h2>Problem updating Product $ProductID</h2>\n";
      }
   } else {
      echo "<h2>Update Cancelled.</h2>\n";
   }
} else {
   echo "<h2>Unable to make changes.</h2>\n";
}
}