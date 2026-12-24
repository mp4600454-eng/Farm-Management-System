<div class="container py-5">
    <div class="section-header text-center mb-4">
        <h2>My Orders</h2>
        <p>View your order history and track order status.</p>
    </div>

    <?php if (!empty($_SESSION["order_message"])): ?>
        <div class="alert alert-info text-center">
            <?php
            echo htmlspecialchars($_SESSION["order_message"]);
            unset($_SESSION["order_message"]);
            ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center">
            <thead class="table-success">
                <tr>
                    <th>Order ID</th>
                    <th>Product</th>
                    <th>Farmer Email</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Order Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($orders && $orders->num_rows > 0): ?>
                    <?php while ($order = $orders->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo (int)$order["order_id"]; ?></td>
                            <td><?php echo htmlspecialchars($order["product_name"]); ?></td>
                            <td><?php echo htmlspecialchars($order["farmer_email"]); ?></td>
                            <td>&#8377;<?php echo number_format((float)$order["price"], 2); ?></td>
                            <td><?php echo (int)$order["quantity"]; ?></td>
                            <td>&#8377;<?php echo number_format((float)$order["total_price"], 2); ?></td>
                            <td><?php echo htmlspecialchars($order["status"]); ?></td>
                            <td><?php echo htmlspecialchars($order["order_date"]); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8">You have not placed any orders yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="text-center mt-4">
        <a href="products.php" class="btn btn-success">Explore Products</a>
    </div>
</div>
