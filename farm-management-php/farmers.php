<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["role"] ?? "", ["farmer", "admin"], true)) {
    header("Location: login.php");
    exit();
}

$farmers = [];

$result = $conn->query("SELECT * FROM `register` ORDER BY rid DESC");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $farmers[] = $row;
    }
}

$pageTitle = "Farmer Details";
$pageContent = "farmers_content.php";

include "base.php";
?>
