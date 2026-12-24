<?php
session_start();
require_once "includes/db.php";

if (($_SESSION["role"] ?? "") !== "farmer") {
    header("Location: login.php");
    exit();
}

$farmerEmail = $_SESSION["email"];

$stmt = $conn->prepare(
    "SELECT order_id, customer_name, customer_email, product_name,
            price, quantity, total_price, status, order_date
     FROM orders
     WHERE farmer_email = ?
     ORDER BY order_date DESC"
);

$stmt->bind_param("s", $farmerEmail);
$stmt->execute();
$farmerOrders = $stmt->get_result();

$pageTitle = "Manage Orders";
$pageContent = "farmer_orders_content.php";
include "base.php";

$stmt->close();
?>
