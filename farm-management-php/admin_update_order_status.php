<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admin_orders.php");
    exit();
}

$orderId = filter_input(INPUT_POST, "order_id", FILTER_VALIDATE_INT);
$status = $_POST["status"] ?? "";
$allowedStatuses = ["Pending", "Accepted", "Delivered", "Cancelled"];

if (!$orderId || !in_array($status, $allowedStatuses, true)) {
    $_SESSION["admin_order_message"] = "Invalid order or status.";
    header("Location: admin_orders.php");
    exit();
}

$stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
$stmt->bind_param("si", $status, $orderId);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    $_SESSION["admin_order_message"] = "Order status updated successfully!";
} else {
    $_SESSION["admin_order_message"] = "No order was updated. It may already have this status or may not exist.";
}

$stmt->close();

header("Location: admin_orders.php");
exit();
?>
