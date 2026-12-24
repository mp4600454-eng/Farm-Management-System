<?php
session_start();
require_once "includes/db.php";

if (($_SESSION["role"] ?? "") !== "customer") {
    header("Location: login.php");
    exit();
}

$customerId = (int)$_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT order_id, product_name, farmer_email, price, quantity,
            total_price, status, order_date
     FROM orders
     WHERE customer_id = ?
     ORDER BY order_date DESC"
);

$stmt->bind_param("i", $customerId);
$stmt->execute();
$orders = $stmt->get_result();

$pageTitle = "My Orders";
$pageContent = "my_orders_content.php";
include "base.php";

$stmt->close();
?>
