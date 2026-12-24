<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["role"] ?? "", ["farmer", "admin"], true)) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: farmers.php");
    exit();
}

$rid = (int)($_POST["rid"] ?? 0);

if ($rid <= 0) {
    header("Location: farmers.php");
    exit();
}

$stmt = $conn->prepare("DELETE FROM `register` WHERE rid = ?");
$stmt->bind_param("i", $rid);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    $_SESSION["farmer_message"] = "Farmer Record Deleted Successfully!";
} else {
    $_SESSION["farmer_message"] = "Farmer record could not be deleted.";
}

$stmt->close();

header("Location: farmers.php");
exit();
?>
