<?php
// update_culinaryknifeproduct.inc.php

// 1) Validate incoming ID
if (!isset($_POST['productID']) || !is_numeric($_POST['productID'])) {
    echo '<h2>You did not select a valid ProductID value</h2>';
    echo '<p><a href="index.php?content=list_culinaryknifeproducts">List Products</a></p>';
    return;
}

$ProductID = (int) $_POST['productID'];

// 2) Fetch the product record
$Product = CulinaryKnifeProduct::findProduct($ProductID);

if (!$Product) {
    echo "<h2>Sorry, Product {$ProductID} not found</h2>";
    echo '<p><a href="index.php?content=list_culinaryknifeproducts">List Products</a></p>';
    return;
}
?>

<h2>Update Product <?php echo $Product->ProductID; ?></h2>

<form action="index.php" method="post">
    <table>
        <tr>
            <td><label for="ProductID">ProductID</label></td>
            <td>
                <input type="text"
                       name="ProductID"
                       id="ProductID"
                       value="<?php echo $Product->ProductID; ?>"
                       readonly>
            </td>
        </tr>
        <tr>
            <td><label for="ProductName">ProductName</label></td>
            <td>
                <input type="text"
                       name="ProductName"
                       id="ProductName"
                       value="<?php echo htmlspecialchars($Product->ProductName, ENT_QUOTES); ?>">
            </td>
        </tr>
        <tr>
            <td><label for="ProductCode">ProductCode</label></td>
            <td>
                <input type="text"
                       name="ProductCode"
                       id="ProductCode"
                       value="<?php echo htmlspecialchars($Product->ProductCode, ENT_QUOTES); ?>">
            </td>
        </tr>
        <tr>
            <td><label for="CategoryID">CategoryID</label></td>
            <td>
                <input type="text"
                       name="CategoryID"
                       id="CategoryID"
                       value="<?php echo $Product->CategoryID; ?>">
            </td>
        </tr>
        <tr>
            <td><label for="ListPrice">ListPrice</label></td>
            <td>
                <input type="text"
                       name="ListPrice"
                       id="ListPrice"
                       value="<?php echo $Product->ListPrice; ?>">
            </td>
        </tr>
        <tr>
            <td><label for="ProductDescription">ProductDescription</label></td>
            <td>
                <textarea name="ProductDescription"
                          id="ProductDescription"
                          rows="4"
                          cols="40"><?php
                    // Some code use $Product->Description property
                    echo htmlspecialchars(
                        $Product->ProductDescription 
                        ?? $Product->Description 
                        ?? '',
                    ENT_QUOTES);
                ?></textarea>
            </td>
        </tr>
        <tr>
            <td><label for="BladeMaterial">BladeMaterial</label></td>
            <td>
                <input type="text"
                       name="BladeMaterial"
                       id="BladeMaterial"
                       value="<?php echo htmlspecialchars($Product->BladeMaterial, ENT_QUOTES); ?>">
            </td>
        </tr>
        <tr>
            <td><label for="WholesalePrice">WholesalePrice</label></td>
            <td>
                <input type="text"
                       name="WholesalePrice"
                       id="WholesalePrice"
                       value="<?php echo $Product->WholesalePrice; ?>">
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align:right;">
                <input type="submit" name="action" value="Cancel">
                <input type="submit" name="action" value="Update Product">
            </td>
        </tr>
    </table>

    <!-- Tell your router which handler to run -->
    <input type="hidden" name="content" value="change_culinaryknifeproduct">
</form>

<script>
    // Focus on the first editable field
    document.getElementById('ProductName').focus();
    document.getElementById('ProductName').select();
</script>
