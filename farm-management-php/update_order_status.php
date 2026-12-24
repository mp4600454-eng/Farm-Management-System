<?php
session_start();
require_once "includes/db.php";

if (($_SESSION["role"] ?? "") !== "farmer") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: farmer_orders.php");
    exit();
}

$orderId = filter_input(INPUT_POST, "order_id", FILTER_VALIDATE_INT);
$status = $_POST["status"] ?? "";
$allowedStatuses = ["Pending", "Accepted", "Delivered", "Cancelled"];

if (!$orderId || !in_array($status, $allowedStatuses, true)) {
    $_SESSION["farmer_order_message"] = "Invalid order or status.";
    header("Location: farmer_orders.php");
    exit();
}

$farmerEmail = $_SESSION["email"];

$stmt = $conn->prepare(
    "UPDATE orders SET status = ?
     WHERE order_id = ? AND farmer_email = ?"
);

$stmt->bind_param("sis", $status, $orderId, $farmerEmail);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    $_SESSION["farmer_order_message"] = "Order status updated successfully!";
} else {
    $_SESSION["farmer_order_message"] = "No order was updated. It may already have this status or may not belong to you.";
}

$stmt->close();

header("Location: farmer_orders.php");
exit();
?>
