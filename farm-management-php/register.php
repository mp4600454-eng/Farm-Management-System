<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["role"] ?? "", ["farmer", "admin"], true)) {
    header("Location: login.php");
    exit();
}

$farmingTypes = [];
$farmingResult = $conn->query("SELECT farmingtype FROM farming");

if ($farmingResult) {
    while ($row = $farmingResult->fetch_assoc()) {
        $farmingTypes[] = $row["farmingtype"];
    }
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $farmername = trim($_POST["farmername"] ?? "");
    $adharnumber = trim($_POST["adharnumber"] ?? "");
    $age = trim($_POST["age"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $phonenumber = trim($_POST["phonenumber"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $farmingtype = trim($_POST["farmingtype"] ?? "");

    if (!preg_match("/^[A-Za-z ]+$/", $farmername)) {
        $error = "Please enter a valid farmer name.";
    } elseif (!preg_match("/^[0-9]{12}$/", $adharnumber)) {
        $error = "Aadhaar number must contain exactly 12 digits. Use dummy details for project testing.";
    } elseif (!ctype_digit($age) || (int)$age < 18 || (int)$age > 100) {
        $error = "Age must be between 18 and 100.";
    } elseif (!in_array($gender, ["male", "female"], true)) {
        $error = "Please select a valid gender.";
    } elseif (!preg_match("/^[0-9]{10}$/", $phonenumber)) {
        $error = "Phone number must contain exactly 10 digits.";
    } elseif (strlen($address) < 5) {
        $error = "Please enter a valid address.";
    } elseif (!in_array($farmingtype, $farmingTypes, true)) {
        $error = "Please select a valid farming type.";
    } else {
        $ageValue = (int)$age;

        $stmt = $conn->prepare(
            "INSERT INTO `register`
             (farmername, adharnumber, age, gender, phonenumber, address, farming)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssissss",
            $farmername,
            $adharnumber,
            $ageValue,
            $gender,
            $phonenumber,
            $address,
            $farmingtype
        );

        if ($stmt->execute()) {
            $stmt->close();
            $_SESSION["farmer_message"] = "Farmer Registered Successfully!";
            header("Location: farmers.php");
            exit();
        } else {
            $error = "Could not register farmer. Please try again.";
        }

        $stmt->close();
    }
}

$pageTitle = "Register Farmers Details";
$pageContent = "register_content.php";
include "base.php";
?>
