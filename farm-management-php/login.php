<?php
session_start();
require_once "includes/db.php";

$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $errorMessage = "Please enter email and password.";
    } else {

        $stmt = $conn->prepare(
            "SELECT id, username, email, password, role FROM `user` WHERE email = ? LIMIT 1"
        );

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["role"] = $user["role"];

            if ($user["role"] === "farmer") {
                header("Location: farmer_dashboard.php");
            } elseif ($user["role"] === "customer") {
                header("Location: customer_dashboard.php");
            } elseif ($user["role"] === "admin") {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();

        } else {
            $errorMessage = "Invalid Credentials";
        }

        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Farm Management</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i|Raleway:300,400,500,700,800" rel="stylesheet">

    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/venobox/venobox.css" rel="stylesheet">
    <link href="assets/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <link href="assets/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

<header id="header">
    <div class="container">
        <div id="logo" class="pull-left">
            <a href="index.php" class="scrollto">Farm Management</a>
        </div>
    </div>
</header>

<section id="intro">
    <div class="intro-container">

        <h1 class="mb-4 pb-0"><span>Login</span></h1>

        <?php if ($errorMessage !== ""): ?>
            <div class="alert alert-warning">
                <?php echo htmlspecialchars($errorMessage); ?>
            </div>
        <?php endif; ?>

        <form class="text-white py-3 px-3" action="login.php" method="post">

            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" class="form-control mb-3"
                       id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control"
                       id="password" name="password" required>
            </div>

            <br>

            <button type="submit" class="form-control bg-success text-white">
                Login
            </button>

            <p class="mb-2 pb-0">New User?</p>
            <a href="signup.php" class="about-btn scrollto">Signup</a>

        </form>
    </div>
</section>

<div class="main">
    <footer id="footer">
        <div class="container">
            <div class="credits">
                <br>
                Developed by <a href="index.php">HARSHITH & AKHIL</a>
            </div>
        </div>
    </footer>
</div>

<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>



