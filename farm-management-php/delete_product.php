<?php
session_start();
require_once "includes/db.php";

$role = $_SESSION["role"] ?? "";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: products.php");
    exit();
}

if (!isset($_SESSION["user_id"]) ||
    !in_array($role, ["farmer", "admin"], true)) {
    header("Location: login.php");
    exit();
}

$pid = filter_input(INPUT_POST, "pid", FILTER_VALIDATE_INT);

if (!$pid) {
    $_SESSION["product_message"] = "Invalid product ID.";
    header("Location: products.php");
    exit();
}

if ($role === "admin") {
    $stmt = $conn->prepare(
        "DELETE FROM addagroproducts WHERE pid = ?"
    );
    $stmt->bind_param("i", $pid);
} else {
    $stmt = $conn->prepare(
        "DELETE FROM addagroproducts WHERE pid = ? AND email = ?"
    );
    $stmt->bind_param("is", $pid, $_SESSION["email"]);
}

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        $_SESSION["product_message"] = "Product deleted successfully!";
    } else {
        $_SESSION["product_message"] = "Product not found or you cannot delete it.";
    }
} else {
    $_SESSION["product_message"] = "Could not delete the product.";
}

$stmt->close();

header("Location: products.php");
exit();
?>
