<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["role"] ?? "", ["farmer", "admin"], true)) {
    header("Location: login.php");
    exit();
}

$records = [];

$result = $conn->query("SELECT * FROM trig ORDER BY timestamp DESC");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $records[] = $row;
    }
}

$pageTitle = "Farmers Triggers Records";
$pageContent = "records_content.php";

include "base.php";
?>
