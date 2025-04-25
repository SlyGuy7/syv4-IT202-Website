<?php
print_r($_POST);
if (!isset($_POST['productID']) or !is_numeric($_POST['productID'])) {
    ?>
    <h2>You did not select a valid ProductID value</h2>
    <a href="index.php?content=list_culinaryknifeproducts">List Products</a>
    <?php
} else {
    // Sanitize the productID input
    $ProductID = $_POST['productID'];
    
    // Fetch the product
    $Product = CulinaryKnifeProduct::findProduct($ProductID);
    
    if ($Product) {
        ?>
        <h2>Update Product <?php echo $Product->ProductID; ?></h2><br>
        <form name="product" action="index.php" method="post">
            <label for="productID">ProductID</label>
            <input type="text" name="productID" id="productID" value="<?php echo $Product->ProductID; ?>" readonly><br>
            
            <label for="productName">Product Name:</label>
            <input type="text" name="ProductName" id="productName" value="<?php echo $Product->ProductName; ?>"><br>
            
            <label for="productCode">Product Code:</label>
            <input type="text" name="ProductCode" id="productCode" value="<?php echo $Product->ProductCode; ?>"><br>
            
            <label for="categoryID">Category ID:</label>
            <input type="text" name="CategoryID" id="categoryID" value="<?php echo $Product->CategoryID; ?>"><br>
            
            <label for="ListPrice">List Price:</label>
            <input type="text" name="ListPrice" id="ListPrice" value="<?php echo $Product->ListPrice; ?>"><br>
            
            <label for="ProductDescription">Description:</label>
            <input type="text" name="ProductDescription" id="ProductDescription" value="<?php echo $Product->Description; ?>"><br>
            
            <label for="BladeMaterial">Blade Material:</label>
            <input type="text" name="BladeMaterial" id="BladeMaterial" value="<?php echo $Product->BladeMaterial; ?>"><br>
            
            <label for="WholesalePrice">Wholesale Price:</label>
            <input type="text" name="WholesalePrice" id="WholesalePrice" value="<?php echo $Product->WholesalePrice; ?>"><br>

            <input type="submit" name="answer" value="Update Product">
            <input type="submit" name="answer" value="Cancel">
            <input type="hidden" name="productID" value="<?php echo $Product->ProductID; ?>">
            <input type="hidden" name="content" value="change_culinaryknifeproduct">
        </form>
        <?php
    } else {
        ?>
        <h2>Sorry, Product <?php echo $ProductID; ?> not found</h2>
        <a href="index.php?content=list_culinaryknifeproducts">List Products</a>
        <?php
    }
}
?>
<script language="javascript">
   document.product.productCode.focus();
   document.product.productCode.select();
</script>
