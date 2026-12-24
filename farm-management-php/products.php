<?php
session_start();
require_once "includes/db.php";

$pageTitle = "Agro Products";

$result = $conn->query("SELECT * FROM addagroproducts ORDER BY pid DESC");

$products = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

$pageContent = "products_content.php";
include "base.php";
?>
