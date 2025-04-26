<?php
ob_start();
include "culinaryknifecategory.php";
include "culinaryknifeproduct.php";

// 1) Fetch all four values
$totalCategories = CulinaryKnifeCategory::getTotalCategories();
$totalItems      = CulinaryKnifeProduct::getTotalProducts();
$listTotal       = CulinaryKnifeProduct::getTotalListPrice();
$wholesaleTotal  = CulinaryKnifeProduct::getTotalWholesalePrice();

// 2) Build XML
$doc       = new DOMDocument("1.0");
$inventory = $doc->createElement("inventory");
$doc->appendChild($inventory);

function addNode($doc, $parent, $name, $value) {
    $node = $doc->createElement($name, $value);
    $parent->appendChild($node);
}

addNode($doc, $inventory, "categories",      $totalCategories);
addNode($doc, $inventory, "items",           $totalItems);
addNode($doc, $inventory, "listpricetotal",  $listTotal);
addNode($doc, $inventory, "wholesaleprice",  $wholesaleTotal);

// 3) Output
header("Content-Type: application/xml");
ob_end_clean();
echo $doc->saveXML();
