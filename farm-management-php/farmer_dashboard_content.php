<div class="container py-5">
    <div class="section-header">
        <h2>Farmer Dashboard</h2>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</p>
    </div>

    <div class="row">

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow p-4 text-center">
                <h4>Farmer Registration</h4>
                <p>Manage farmer information.</p>
                <a href="register.php" class="btn btn-success">Register Farmer</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow p-4 text-center">
                <h4>Farming Details</h4>
                <p>Add and manage farming types.</p>
                <a href="farming.php" class="btn btn-success">Manage Farming</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow p-4 text-center">
                <h4>Farmer Details</h4>
                <p>View registered farmers.</p>
                <a href="farmers.php" class="btn btn-success">View Farmers</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow p-4 text-center">
                <h4>Agro Products</h4>
                <p>Add and manage agricultural products.</p>
                <a href="products.php" class="btn btn-success">Manage Products</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow p-4 text-center">
                <h4>Records</h4>
                <p>View farming records.</p>
                <a href="records.php" class="btn btn-success">View Records</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card shadow p-4 text-center">
                <h4>Manage Customer Orders</h4>
                <p>View customer orders and update their status.</p>
                <a href="farmer_orders.php" class="btn btn-success">Manage Orders</a>
            </div>
        </div>

    </div>
</div>

