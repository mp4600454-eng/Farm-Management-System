<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION["user_id"]) || !in_array(($_SESSION["role"] ?? ""), ["farmer", "admin"], true)) {
    header("Location: login.php");
    exit();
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
        $username = $_SESSION["username"];
        $email = $_SESSION["email"];
        $priceValue = (int)$price;

        $stmt = $conn->prepare(
            "INSERT INTO addagroproducts (username, email, productname, productdesc, price)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("ssssi", $username, $email, $productname, $productdesc, $priceValue);

        if ($stmt->execute()) {
            $stmt->close();
            $_SESSION["product_message"] = "Product added successfully!";
            header("Location: products.php");
            exit();
        } else {
            $error = "Could not add the product. Please try again.";
        }

        $stmt->close();
    }
}

$pageTitle = "Add Agro Product";
$pageContent = "add_product_content.php";
include "base.php";
?>

