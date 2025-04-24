<?php
// Steven Vernikov | 3/11/25 | IT-202-002 | Phase 2 | syv4@njit.edu
require_once('database.php');
class CulinaryKnifeProduct {
    public $ProductID;
    public $ProductCode;
    public $ProductName;
    public $Description;
    public $BladeMaterial;
    public $CategoryID;
    public $WholesalePrice;
    public $ListPrice;
    public $DateCreated;

    function __construct($productID, $productCode, $productName, $Description, $BladeMaterial, $CategoryID, $WholesalePrice, $ListPrice, $DateCreated)
   {
       $this->ProductID = $productID;
       $this->ProductCode = $productCode;
       $this->ProductName = $productName;
         $this->Description = $Description;
            $this->BladeMaterial = $BladeMaterial;
            $this->CategoryID = $CategoryID;
            $this->WholesalePrice = $WholesalePrice;
            $this->ListPrice = $ListPrice;
          $this->DateCreated = $DateCreated;
   }
    function save()
   {
       $db = getDB();
       $query = "INSERT INTO CulinaryKnifeProducts VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
       $stmt = $db->prepare($query);
       $stmt->bind_param(
           "issssidd",
           $this->ProductID,
           $this->ProductCode,
              $this->ProductName,
                 $this->Description,
                 $this->BladeMaterial,
                 $this->CategoryID,
                 $this->WholesalePrice,
                 $this->ListPrice
       );
       $result = $stmt->execute();
       $db->close();
       return $result;
   }
    // Retrieve all products
    static function getProducts()
   {
       $db = getDB();
       $query = "SELECT * FROM CulinaryKnifeProducts";
       $result = $db->query($query);
       if (mysqli_num_rows($result) > 0) {
           $products = array();
           while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
               $product = new CulinaryKnifeProduct(
                   $row['ProductID'],
                   $row['ProductCode'],
                   $row['ProductName'],
                   $row['Description'],
                   $row['BladeMaterial'],
                     $row['CategoryID'],
                        $row['WholesalePrice'],
                        $row['ListPrice'],
                   $row['DateCreated']
               );
               array_push($products, $product);
               unset($Product);
           }
           $db->close();
           return $products;
       } else {
           $db->close();
           return NULL;
       }
   }
   static function findProduct($productID)
   {
       $db = getDB();
       $query = "SELECT * FROM CulinaryKnifeProducts WHERE productID = $productID";
       $result = $db->query($query);
       $row = $result->fetch_array(MYSQLI_ASSOC);
       if ($row) {
           $product = new CulinaryKnifeProduct(
            $row['ProductID'],
            $row['ProductCode'],
            $row['ProductName'],
            $row['Description'],
            $row['BladeMaterial'],
              $row['CategoryID'],
                 $row['WholesalePrice'],
                 $row['ListPrice'],
            $row['DateCreated']
           );
           $db->close();
           return $product;
       } else {
           $db->close();
           return NULL;
       }
   }
   function updateProduct()
   {
       $db = getDB();
       $query = "UPDATE CulinaryKnifeProducts SET ProductID = ?, ProductCode = ?, " .
           "ProductName = ?, Description = ?, BladeMaterial = ?, CategoryID = ?, WholesalePrice = ?, ListPrice = ? " .
           "WHERE ProductID = $this->ProductID";
       $stmt = $db->prepare($query);
       $stmt->bind_param(
           "issssidd",
           $this->ProductID,
           $this->ProductCode,
           $this->ProductName,
            $this->Description,
            $this->BladeMaterial,
            $this->CategoryID,
            $this->WholesalePrice,
            $this->ListPrice
        
       );
       $result = $stmt->execute();
       $db->close();
       return $result;
   }
   function removeProduct()
   {
       $db = getDB();
       $query = "DELETE FROM CulinaryKnifeProducts WHERE productID = $this->ProductID";
       $result = $db->query($query);
       $db->close();
       return $result;
   }
   static function getProductByCategory($CategoryID)
    {
         $db = getDB();
         $query = "SELECT * FROM CulinaryKnifeProducts WHERE CategoryID = $CategoryID";
         $result = $db->query($query);
         if (mysqli_num_rows($result) > 0) {
              $products = array();
              while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
                $product = new CulinaryKnifeProduct(
                     $row['ProductID'],
                     $row['ProductCode'],
                     $row['ProductName'],
                     $row['Description'],
                     $row['BladeMaterial'],
                        $row['CategoryID'],
                            $row['WholesalePrice'],
                            $row['ListPrice'],
                     $row['DateCreated']
                );
                array_push($products, $product);
                unset($product);
              }
              $db->close();
              return $products;
         } else {
              $db->close();
              return NULL;
         }
    }
    static function getTotalProuct()
{
    $db = getDB();
    $query = "SELECT COUNT(*) as total FROM items";
    $result = $db->query($query);
    if ($result) {
        $row = $result->fetch_array(MYSQLI_ASSOC);
        $totalItems = $row['total'];
        $db->close();
        return $totalItems;
    } else {
        $db->close();
        return 0;
    }
}
    // similar to getTotalCategories
    static function getTotalListPrice()
    {
        $db = getDB();
        $query = "SELECT SUM(listPrice) as total FROM items";
        $result = $db->query($query);
        if ($result) {
            $row = $result->fetch_array(MYSQLI_ASSOC);
            $totalListPrice = $row['total'];
            $db->close();
            return $totalListPrice;
        } else {
            $db->close();
            return 0;
        }
    }
    // use SUM instead of COUNT
    static function getTotalWholesalePrice()
    {
        $db = getDB();
        $query = "SELECT SUM(listPrice) as total FROM CulinaryKnifeProducts";
        $result = $db->query($query);
        if ($result) {
            $row = $result->fetch_array(MYSQLI_ASSOC);
            $totalListPrice = $row['total'];
            $db->close();
            return $totalListPrice;
        } else {
            $db->close();
            return 0;
        }
    }
}
?>