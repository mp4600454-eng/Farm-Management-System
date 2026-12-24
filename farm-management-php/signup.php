<?php
session_start();
require_once "includes/db.php";

$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";

    if ($username === "" || $email === "" || $password === "") {
        $errorMessage = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $errorMessage = "Password must be at least 8 characters long.";
    } elseif (!in_array($role, ["farmer", "customer"], true)) {
        $errorMessage = "Please select a valid account type.";
    } else {

        $check = $conn->prepare(
            "SELECT id FROM `user` WHERE email = ? LIMIT 1"
        );

        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $errorMessage = "Email Already Exist";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insert = $conn->prepare(
                "INSERT INTO `user` (username, email, password, role)
                 VALUES (?, ?, ?, ?)"
            );

            $insert->bind_param(
                "ssss",
                $username,
                $email,
                $hashedPassword,
                $role
            );

            if ($insert->execute()) {
                $successMessage = "Signup Success! Please Login.";
            } else {
                $errorMessage = "Registration failed. Please try again.";
            }

            $insert->close();
        }

        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup - Farm Management</title>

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

        <h1 class="mb-1"><span>Sign Up</span></h1>

        <?php if ($successMessage !== ""): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($successMessage); ?>
            </div>
        <?php endif; ?>

        <?php if ($errorMessage !== ""): ?>
            <div class="alert alert-warning">
                <?php echo htmlspecialchars($errorMessage); ?>
            </div>
        <?php endif; ?>

        <form class="text-white py-3 px-3" action="signup.php" method="post">

            <div class="form-group">
                <label for="username">UserName</label>
                <input type="text" class="form-control mb-2"
                       name="username" id="username" required>
            </div>

            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" class="form-control mb-2"
                       id="email" name="email" required>
                <small class="form-text text-muted">
                    We'll never share your email with anyone else.
                </small>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control mb-2"
                       name="password" id="password" minlength="8" required>
                <small class="form-text text-muted">
                    Password must contain at least 8 characters.
                </small>
            </div>

            <div class="form-group">
                <label for="role">Select Account Type</label>
                <select name="role" id="role" class="form-control mb-2" required>
                    <option value="">Choose Role</option>
                    <option value="farmer">Farmer</option>
                    <option value="customer">Customer</option>
                </select>
            </div>

            <br>

            <button type="submit" class="form-control bg-success text-white">
                Sign Up
            </button>

            <p class="mb-2 pb-0">Already User?</p>
            <a href="login.php" class="about-btn scrollto">Login</a>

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
