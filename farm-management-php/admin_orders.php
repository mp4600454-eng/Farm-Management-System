<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: login.php");
    exit();
}

$stmt = $conn->prepare(
    "SELECT order_id, customer_name, customer_email, product_name,
            farmer_email, price, quantity, total_price, status, order_date
     FROM orders
     ORDER BY order_date DESC"
);

$stmt->execute();
$adminOrders = $stmt->get_result();

$pageTitle = "All Customer Orders";
$pageContent = "admin_orders_content.php";
include "base.php";

$stmt->close();
?>
