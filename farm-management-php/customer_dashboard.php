<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "customer") {
    header("Location: login.php");
    exit();
}

$pageTitle = "Customer Dashboard";
$pageContent = "customer_dashboard_content.php";
include "base.php";
?>
