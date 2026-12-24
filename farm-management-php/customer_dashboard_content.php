<style>
.customer-dashboard {
    padding: 55px 0;
    background: #f5f8f5;
}

.customer-welcome {
    background: linear-gradient(120deg, #145c35, #279653);
    color: white;
    padding: 42px;
    border-radius: 18px;
    margin-bottom: 40px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.10);
}

.customer-welcome h2 {
    color: white;
    font-weight: 700;
    margin-bottom: 12px;
}

.customer-welcome p {
    margin: 0;
    font-size: 16px;
}

.customer-card {
    background: white;
    border: none;
    border-radius: 16px;
    padding: 32px 22px;
    text-align: center;
    height: 100%;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    transition: 0.3s ease;
}

.customer-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.12);
}

.customer-icon {
    width: 72px;
    height: 72px;
    line-height: 72px;
    border-radius: 50%;
    background: #e6f4e9;
    color: #218747;
    font-size: 29px;
    margin: 0 auto 22px;
}

.customer-card h4 {
    color: #205c37;
    font-weight: 700;
    margin-bottom: 14px;
}

.customer-card p {
    color: #777;
    min-height: 48px;
}

.customer-card .btn {
    border-radius: 25px;
    padding: 10px 25px;
    font-weight: 600;
}
</style>

<div class="customer-dashboard">
    <div class="container">

        <div class="customer-welcome">
            <h2>Welcome Back, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>
            <p>Manage your purchases, explore fresh agricultural products and track your orders.</p>
        </div>

        <div class="row">

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="customer-card">
                    <div class="customer-icon">
                        <i class="fa fa-leaf"></i>
                    </div>
                    <h4>Explore Agro Products</h4>
                    <p>Discover fresh agricultural products directly from farmers.</p>
                    <a href="products.php" class="btn btn-success">Explore Products</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="customer-card">
                    <div class="customer-icon">
                        <i class="fa fa-shopping-bag"></i>
                    </div>
                    <h4>My Orders</h4>
                    <p>View your purchase history and track order status.</p>
                    <a href="my_orders.php" class="btn btn-success">View Orders</a>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="customer-card">
                    <div class="customer-icon">
                        <i class="fa fa-user"></i>
                    </div>
                    <h4>My Profile</h4>
                    <p>View and manage your personal account information.</p>
                    <a href="profile.php" class="btn btn-success">View Profile</a>
                </div>
            </div>

        </div>
    </div>
</div>
