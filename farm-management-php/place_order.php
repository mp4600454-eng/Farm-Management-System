<?php
session_start();
require_once "includes/db.php";

if (($_SESSION["role"] ?? "") !== "customer") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: products.php");
    exit();
}

$productId = filter_input(INPUT_POST, "pid", FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, "quantity", FILTER_VALIDATE_INT);

if (!$productId || !$quantity || $quantity < 1 || $quantity > 1000) {
    $_SESSION["order_message"] = "Invalid product or quantity.";
    header("Location: products.php");
    exit();
}

$stmt = $conn->prepare(
    "SELECT pid, productname, email, price FROM addagroproducts WHERE pid = ?"
);
$stmt->bind_param("i", $productId);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    $_SESSION["order_message"] = "Product not found.";
    header("Location: products.php");
    exit();
}

$customerId = (int)$_SESSION["user_id"];
$customerName = $_SESSION["username"];
$customerEmail = $_SESSION["email"];
$productName = $product["productname"];
$farmerEmail = $product["email"];
$price = (float)$product["price"];
$totalPrice = $price * $quantity;

$stmt = $conn->prepare(
    "INSERT INTO orders
    (customer_id, customer_name, customer_email, product_id,
     product_name, farmer_email, price, quantity, total_price)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ississdid",
    $customerId,
    $customerName,
    $customerEmail,
    $productId,
    $productName,
    $farmerEmail,
    $price,
    $quantity,
    $totalPrice
);

if ($stmt->execute()) {
    $_SESSION["order_message"] = "Order placed successfully! Your order is Pending.";
} else {
    $_SESSION["order_message"] = "Unable to place order. Please try again.";
}

$stmt->close();

header("Location: my_orders.php");
exit();
?>
