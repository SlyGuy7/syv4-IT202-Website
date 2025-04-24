Steven Vernikov | 4/24/25 | IT-202-002 | Phase 5 | syv4@njit.edu
<?php
ob_start();
include("culinaryknifecategory.php");
require_once("culinaryknifeproduct.php");
// Fetch values using the static methods from category.php and item.php
$totalCategories = CulinaryKnifeCategory::getTotalCategories();
$totalProducts = CulinaryKnifeProduct::getTotalProuct();
$listpricetotal = CulinaryKnifeProduct::getTotalListPrice();
$wholesaletotal = CulinaryKnifeProduct::getTotalWholesalePrice();
$doc = new DOMDocument("1.0");
$inventory = $doc->createElement("inventory");
$inventory = $doc->appendChild($inventory);
// Add <categories> XML element with value
$categories = $doc->createElement("categories", $totalCategories);
$categories = $inventory->appendChild($categories);
// Add <items> XML element with value
$items = $doc->createElement("products", $totalProducts);
$items = $inventory->appendChild($items);
// Add <listpricetotal> XML element with value
$listpricetotals = $doc->createElement("listpricetotal", $listpricetotal);
$listpricetotals = $inventory->appendChild($listpricetotals);
// Add <wholesaletotal> XML element with value
$wholesaletotals = $doc->createElement("wholesaletotal", $wholesaletotal);
$wholesaletotals = $inventory->appendChild($wholesaletotals);
$output = $doc->saveXML();
header("Content-type: application/xml");
ob_end_clean();
echo $output;
?>