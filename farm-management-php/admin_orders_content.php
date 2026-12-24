<div class="container py-5">
    <div class="section-header text-center mb-4">
        <h2>All Customer Orders</h2>
        <p>View and manage orders placed by customers across all farmers.</p>
    </div>

    <?php if (!empty($_SESSION["admin_order_message"])): ?>
        <div class="alert alert-info text-center">
            <?php
            echo htmlspecialchars($_SESSION["admin_order_message"]);
            unset($_SESSION["admin_order_message"]);
            ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center">
            <thead class="table-success">
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Customer Email</th>
                    <th>Product</th>
                    <th>Farmer Email</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Order Date</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($adminOrders && $adminOrders->num_rows > 0): ?>
                    <?php while ($order = $adminOrders->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo (int)$order["order_id"]; ?></td>
                            <td><?php echo htmlspecialchars($order["customer_name"]); ?></td>
                            <td><?php echo htmlspecialchars($order["customer_email"]); ?></td>
                            <td><?php echo htmlspecialchars($order["product_name"]); ?></td>
                            <td><?php echo htmlspecialchars($order["farmer_email"]); ?></td>
                            <td>&#8377;<?php echo number_format((float)$order["price"], 2); ?></td>
                            <td><?php echo (int)$order["quantity"]; ?></td>
                            <td>&#8377;<?php echo number_format((float)$order["total_price"], 2); ?></td>
                            <td><?php echo htmlspecialchars($order["status"]); ?></td>
                            <td><?php echo htmlspecialchars($order["order_date"]); ?></td>
                            <td>
                                <form method="POST" action="admin_update_order_status.php">
                                    <input type="hidden" name="order_id"
                                           value="<?php echo (int)$order["order_id"]; ?>">

                                    <select name="status" class="form-select mb-2" required>
                                        <?php foreach (["Pending", "Accepted", "Delivered", "Cancelled"] as $status): ?>
                                            <option value="<?php echo $status; ?>"
                                                <?php echo $order["status"] === $status ? "selected" : ""; ?>>
                                                <?php echo $status; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <button type="submit" class="btn btn-success btn-sm">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11">No customer orders found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="text-center mt-4">
        <a href="admin_dashboard.php" class="btn btn-success">Back to Admin Dashboard</a>
    </div>
</div>
