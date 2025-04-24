<?php
// Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu
require_once('database.php');
// require_once('culinaryknifeproduct.php');
// require_once('culinaryknifecategory.php');
class CulinaryKnifeCategory
{
   public $categoryID;
   public $categoryCode;
   public $categoryName;
   public $AisleNumber;
    public $DateCreated;
   function __construct($categoryID, $categoryCode, $categoryName, $AisleNumber, $DateCreated)
   {
       $this->categoryID = $categoryID;
       $this->categoryCode = $categoryCode;
       $this->categoryName = $categoryName;
       $this->AisleNumber = $AisleNumber;
          $this->DateCreated = $DateCreated;
   }
   function __toString()
   {
       $output = "<h2>Category Number: $this->categoryID</h2>\n" .
           "<h2>$this->categoryCode, $this->categoryName</h2>\n";
       return $output;
   }
   function save()
   {
       $db = getDB();
       $query = "INSERT INTO CulinaryKnifeCategories VALUES (?, ?, ?, ?, NOW())";
       $stmt = $db->prepare($query);
       $stmt->bind_param(
           "issi",
           $this->categoryID,
           $this->categoryCode,
           $this->categoryName,
            $this->AisleNumber,
       );
       $result = $stmt->execute();
       $db->close();
       return $result;
   }
   static function getCategories()
   {
       $db = getDB();
       $query = "SELECT * FROM CulinaryKnifeCategories";
       $result = $db->query($query);
       if (mysqli_num_rows($result) > 0) {
           $categories = array();
           while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
               $category = new CulinaryKnifeCategory(
                   $row['CategoryID'],
                   $row['CategoryCode'],
                   $row['CategoryName'],
                   $row['AisleNumber'],
                   $row['DateCreated']
               );
               array_push($categories, $category);
               unset($category);
           }
           $db->close();
           return $categories;
       } else {
           $db->close();
           return NULL;
       }
   }
   static function findCategory($categoryID)
   {
       $db = getDB();
       $query = "SELECT * FROM CulinaryKnifeCategories WHERE categoryID = $categoryID";
       $result = $db->query($query);
       $row = $result->fetch_array(MYSQLI_ASSOC);
       if ($row) {
           $category = new CulinaryKnifeCategory(
               $row['CategoryID'],
               $row['CategoryCode'],
               $row['CategoryName'],
               $row['AisleNumber'],
                $row['DateCreated']
           );
           $db->close();
           return $category;
       } else {
           $db->close();
           return NULL;
       }
   }
   function updateCategory()
   {
       $db = getDB();
       $query = "UPDATE CulinaryKnifeCategories SET categoryID = ?, categoryCode = ?, " .
           "categoryName = ?, AisleNumber = ? " .
           "WHERE categoryID = $this->categoryID";
       $stmt = $db->prepare($query);
       $stmt->bind_param(
           "issi",
           $this->categoryID,
           $this->categoryCode,
           $this->categoryName,
            $this->AisleNumber
       );
       $result = $stmt->execute();
       $db->close();
       return $result;
   }
   function removeCategory()
   {
       $db = getDB();
       $query = "DELETE FROM CulinaryKnifeCategories WHERE categoryID = $this->categoryID";
       $result = $db->query($query);
       $db->close();
       return $result;
   }
static function getTotalCategories()
{
   $db = getDB();
   $query = "SELECT COUNT(CategoryID) FROM CulinaryKnifeCategories";
   $result = $db->query($query);
   $row = $result->fetch_array();
   if ($row) {
       return $row[0];
   } else {
       return NULL;
   }
}
}
?>