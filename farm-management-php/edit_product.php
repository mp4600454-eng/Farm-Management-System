<?php
session_start();
require_once "includes/db.php";

$role = $_SESSION["role"] ?? "";

if (!isset($_SESSION["user_id"]) ||
    !in_array($role, ["farmer", "admin"], true)) {
    header("Location: login.php");
    exit();
}

$pid = filter_input(INPUT_GET, "pid", FILTER_VALIDATE_INT);

if (!$pid) {
    die("Invalid product ID.");
}

if ($role === "admin") {
    $stmt = $conn->prepare(
        "SELECT * FROM addagroproducts WHERE pid = ?"
    );
    $stmt->bind_param("i", $pid);
} else {
    $stmt = $conn->prepare(
        "SELECT * FROM addagroproducts WHERE pid = ? AND email = ?"
    );
    $stmt->bind_param("is", $pid, $_SESSION["email"]);
}

$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    die("Product not found or you do not have permission to edit it.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $productname = trim($_POST["productname"] ?? "");
    $productdesc = trim($_POST["productdesc"] ?? "");
    $price = trim($_POST["price"] ?? "");

    if ($productname === "" || $productdesc === "" || $price === "") {
        $error = "Please fill in all fields.";
    } elseif (!is_numeric($price) || $price < 0 || floor((float)$price) != (float)$price) {
        $error = "Please enter a valid whole-number price.";
    } else {
        $priceValue = (int)$price;

        if ($role === "admin") {
            $update = $conn->prepare(
                "UPDATE addagroproducts
                 SET productname = ?, productdesc = ?, price = ?
                 WHERE pid = ?"
            );

            $update->bind_param(
                "ssii",
                $productname,
                $productdesc,
                $priceValue,
                $pid
            );
        } else {
            $update = $conn->prepare(
                "UPDATE addagroproducts
                 SET productname = ?, productdesc = ?, price = ?
                 WHERE pid = ? AND email = ?"
            );

            $update->bind_param(
                "ssiis",
                $productname,
                $productdesc,
                $priceValue,
                $pid,
                $_SESSION["email"]
            );
        }

        if ($update->execute()) {
            $update->close();
            $_SESSION["product_message"] = "Product updated successfully!";
            header("Location: products.php");
            exit();
        } else {
            $error = "Could not update the product. Please try again.";
        }

        $update->close();
    }

    $product["productname"] = $productname;
    $product["productdesc"] = $productdesc;
    $product["price"] = $price;
}

$pageTitle = "Edit Agro Product";
$pageContent = "edit_product_content.php";
include "base.php";
?>
