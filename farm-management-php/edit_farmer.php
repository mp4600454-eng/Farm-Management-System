<?php
session_start();
require_once "includes/db.php";

if (!isset($_SESSION["user_id"]) ||
    !in_array($_SESSION["role"] ?? "", ["farmer", "admin"], true)) {
    header("Location: login.php");
    exit();
}

$rid = (int)($_GET["rid"] ?? 0);

if ($rid <= 0) {
    header("Location: farmers.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM `register` WHERE rid = ?");
$stmt->bind_param("i", $rid);
$stmt->execute();
$result = $stmt->get_result();
$farmer = $result->fetch_assoc();
$stmt->close();

if (!$farmer) {
    header("Location: farmers.php");
    exit();
}

$farmingTypes = [];
$result = $conn->query("SELECT farmingtype FROM farming");

if ($result) {
    while ($row = $result->fetch_assoc()) {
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
        $error = "Aadhaar number must contain exactly 12 digits. Use dummy details for testing.";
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

        $update = $conn->prepare(
            "UPDATE `register`
             SET farmername=?, adharnumber=?, age=?, gender=?,
                 phonenumber=?, address=?, farming=?
             WHERE rid=?"
        );

        $update->bind_param(
            "ssissssi",
            $farmername,
            $adharnumber,
            $ageValue,
            $gender,
            $phonenumber,
            $address,
            $farmingtype,
            $rid
        );

        if ($update->execute()) {
            $update->close();
            $_SESSION["farmer_message"] = "Farmer Details Updated Successfully!";
            header("Location: farmers.php");
            exit();
        } else {
            $error = "Could not update farmer details.";
        }

        $update->close();
    }

    $farmer = [
        "rid" => $rid,
        "farmername" => $farmername,
        "adharnumber" => $adharnumber,
        "age" => $age,
        "gender" => $gender,
        "phonenumber" => $phonenumber,
        "address" => $address,
        "farming" => $farmingtype
    ];
}

$pageTitle = "Edit Farmer Details";
$pageContent = "edit_farmer_content.php";
include "base.php";
?>
