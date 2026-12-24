<style>
.admin-dashboard {
    padding: 55px 0;
    background: #f5f8f5;
}
.admin-welcome {
    background: linear-gradient(120deg, #145c35, #279653);
    color: white;
    padding: 42px;
    border-radius: 18px;
    margin-bottom: 40px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.10);
}
.admin-welcome h2 {
    color: white;
    font-weight: 700;
    margin-bottom: 12px;
}
.admin-welcome p {
    margin: 0;
    font-size: 16px;
}
.admin-card {
    background: white;
    border: none;
    border-radius: 16px;
    padding: 32px 22px;
    text-align: center;
    height: 100%;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    transition: 0.3s ease;
}
.admin-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.12);
}
.admin-icon {
    width: 72px;
    height: 72px;
    line-height: 72px;
    border-radius: 50%;
    background: #e6f4e9;
    color: #218747;
    font-size: 29px;
    margin: 0 auto 22px;
}
.admin-card h4 {
    color: #205c37;
    font-weight: 700;
    margin-bottom: 14px;
}
.admin-card p {
    color: #777;
    min-height: 48px;
}
.admin-card .btn {
    border-radius: 25px;
    padding: 10px 25px;
    font-weight: 600;
}
</style>

<div class="admin-dashboard">
    <div class="container">
        <div class="admin-welcome">
            <h2>Welcome, Admin <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>
            <p>Manage farmers, agricultural products, customer orders and system records from one place.</p>
        </div>

        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="admin-card">
                    <div class="admin-icon"><i class="fa fa-user-plus"></i></div>
                    <h4>Farmer Registration</h4>
                    <p>Register and manage farmer information.</p>
                    <a href="register.php" class="btn btn-success">Register Farmer</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="admin-card">
                    <div class="admin-icon"><i class="fa fa-users"></i></div>
                    <h4>Farmer Details</h4>
                    <p>View and manage registered farmers.</p>
                    <a href="farmers.php" class="btn btn-success">View Farmers</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="admin-card">
                    <div class="admin-icon"><i class="fa fa-leaf"></i></div>
                    <h4>Farming Details</h4>
                    <p>Manage available farming types.</p>
                    <a href="farming.php" class="btn btn-success">Manage Farming</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="admin-card">
                    <div class="admin-icon"><i class="fa fa-shopping-basket"></i></div>
                    <h4>Agro Products</h4>
                    <p>View and manage agricultural products.</p>
                    <a href="products.php" class="btn btn-success">Manage Products</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="admin-card">
                    <div class="admin-icon"><i class="fa fa-shopping-cart"></i></div>
                    <h4>Customer Orders</h4>
                    <p>Review customer orders and their status.</p>
                    <a href="admin_orders.php" class="btn btn-success">View Orders</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="admin-card">
                    <div class="admin-icon"><i class="fa fa-database"></i></div>
                    <h4>System Records</h4>
                    <p>View activity records in the system.</p>
                    <a href="records.php" class="btn btn-success">View Records</a>
                </div>
            </div>
        </div>
    </div>
</div>
