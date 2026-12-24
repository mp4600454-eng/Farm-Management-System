<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["role"] ?? "", ["farmer", "admin"], true)) {
    header("Location: login.php");
    exit();
}

$error = "";

if (!empty($_SESSION["farming_message"])) {
    $success = $_SESSION["farming_message"];
    unset($_SESSION["farming_message"]);
} else {
    $success = "";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $farmingtype = trim($_POST["farming"] ?? "");

    if ($farmingtype === "" || strlen($farmingtype) > 200) {
        $error = "Please enter a valid farming type (maximum 200 characters).";
    } else {
        $check = $conn->prepare(
            "SELECT fid FROM farming WHERE farmingtype = ?"
        );
        $check->bind_param("s", $farmingtype);
        $check->execute();
        $exists = $check->get_result()->num_rows > 0;
        $check->close();

        if ($exists) {
            $error = "Farming Type Already Exist";
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO farming (farmingtype) VALUES (?)"
            );
            $stmt->bind_param("s", $farmingtype);

            if ($stmt->execute()) {
                $stmt->close();
                $_SESSION["farming_message"] = "Farming Added";
                header("Location: farming.php");
                exit();
            } else {
                $error = "Could not add farming type. Please try again.";
            }

            $stmt->close();
        }
    }
}

$pageTitle = "Add Farming";
$pageContent = "farming_content.php";
include "base.php";
?>
