
<?php
session_start();

if (isset($_SESSION["user_id"])) {
    if ($_SESSION["role"] === "farmer") {
        header("Location: farmer_dashboard.php");
        exit();
    } elseif ($_SESSION["role"] === "customer") {
        header("Location: customer_dashboard.php");
        exit();
    } elseif ($_SESSION["role"] === "admin") {
        header("Location: admin_dashboard.php");
        exit();
    }
}

header("Location: signup.php");
exit();
?>
