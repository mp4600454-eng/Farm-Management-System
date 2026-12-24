<?php
session_start();

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: login.php");
    exit();
}

$pageTitle = "Admin Dashboard";
$pageContent = "admin_dashboard_content.php";
include "base.php";
?>
