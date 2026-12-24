<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION["user_id"]) || ($_SESSION["role"] ?? "") !== "customer") {
    header("Location: login.php");
    exit();
}

$userId = (int)$_SESSION["user_id"];

$stmt = $conn->prepare("SELECT username, email, role FROM `user` WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$profile) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$pageTitle = "My Profile";
$pageContent = "profile_content.php";
include "base.php";
?>
