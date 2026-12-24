<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION["role"] ?? "";
$username = $_SESSION["username"] ?? "Guest";

$pageTitle = $pageTitle ?? "Farm Management System";
$heroTitle = $heroTitle ?? "CONNECTING FARMS TO MARKETS";
$heroText = $heroText ?? "A Digital Marketplace for Agricultural Products";
$heroButton = $heroButton ?? "EXPLORE PRODUCTS";
$heroLink = $heroLink ?? "products.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle); ?></title>

<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,700|Raleway:300,400,500,700,800" rel="stylesheet">

<link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/vendor/venobox/venobox.css" rel="stylesheet">
<link href="assets/vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet">
<link href="assets/vendor/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet">
<link href="assets/vendor/aos/aos.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet">

<style>
* {
    font-family: "Times New Roman", Times, serif !important;
}
</style>
</head>

<body>

<header id="header">
<div class="container">

<div id="logo" class="pull-left">
<a href="index.php" class="scrollto">F.M.S</a>
</div>

<nav id="nav-menu-container">
<ul class="nav-menu">

<li class="menu-active"><a href="index.php">Home</a></li>

<?php if ($role === "admin"): ?>
<li><a href="admin_dashboard.php">Admin Dashboard</a></li>
<li><a href="register.php">Farmer Register</a></li>
<li><a href="farming.php">Add Farming</a></li>
<li><a href="farmers.php">Farmer Details</a></li>
<li><a href="products.php">Agro Products</a></li>
<li><a href="admin_orders.php">Customer Orders</a></li>
<li><a href="records.php">Records</a></li>

<?php elseif ($role === "farmer"): ?>
<li><a href="register.php">Farmer Register</a></li>
<li><a href="farming.php">Add Farming</a></li>
<li><a href="farmers.php">Farmer Details</a></li>
<li><a href="products.php">Agro Products</a></li>
<li><a href="farmer_orders.php">My Customer Orders</a></li>
<li><a href="records.php">Records</a></li>

<?php elseif ($role === "customer"): ?>
<li><a href="products.php">Agro Products</a></li>

<?php else: ?>
<li><a href="products.php">Agro Products</a></li>
<li class="buy-tickets"><a href="login.php">Signin</a></li>
<?php endif; ?>

<?php if ($role !== ""): ?>
<li class="buy-tickets">
<a href="#">Welcome <?php echo htmlspecialchars($username); ?></a>
</li>
<li class="buy-tickets"><a href="logout.php">Logout</a></li>
<?php endif; ?>

</ul>
</nav>
</div>
</header>

<section id="intro">
<div class="intro-container">

<?php if ($role === "customer"): ?>
<h1 class="mb-4 pb-0">FRESH FROM FARM TO YOU</h1>
<p class="mb-4 pb-0">Buy Quality Agricultural Products Online</p>
<a href="products.php" class="about-btn scrollto">EXPLORE PRODUCTS</a>

<?php elseif ($role === "farmer"): ?>
<h1 class="mb-4 pb-0">GROW YOUR BUSINESS WITH US</h1>
<p class="mb-4 pb-0">Manage Your Farm Products. Reach More Customers.</p>
<a href="products.php" class="about-btn scrollto">MANAGE PRODUCTS</a>

<?php elseif ($role === "admin"): ?>
<h1 class="mb-4 pb-0">FARMER MANAGEMENT SYSTEM</h1>
<p class="mb-4 pb-0">Manage Farmers, Products and Agricultural Records.</p>
<a href="admin_dashboard.php" class="about-btn scrollto">ADMIN DASHBOARD</a>

<?php else: ?>
<h1 class="mb-4 pb-0"><?php echo htmlspecialchars($heroTitle); ?></h1>
<p class="mb-4 pb-0"><?php echo htmlspecialchars($heroText); ?></p>
<a href="<?php echo htmlspecialchars($heroLink); ?>" class="about-btn scrollto">
<?php echo htmlspecialchars($heroButton); ?>
</a>
<?php endif; ?>

</div>
</section>

<main id="main">
<?php if (isset($pageContent)) { include $pageContent; } ?>
</main>

<footer id="footer">
<div class="container">
<div class="credits">
<br>
Developed by <a href="index.php">Anees</a>
</div>
</div>
</footer>

<a href="#" class="back-to-top">
<i class="fa fa-angle-up"></i>
</a>

<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/jquery.easing/jquery.easing.min.js"></script>
<script src="assets/vendor/venobox/venobox.min.js"></script>
<script src="assets/vendor/owl.carousel/owl.carousel.min.js"></script>
<script src="assets/vendor/superfish/superfish.min.js"></script>
<script src="assets/vendor/hoverIntent/hoverIntent.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>

