<style>
.products-heading {
    margin: 25px 0;
    font-weight: 700;
    color: #2d572c;
}
.product-card {
    border: 1px solid #e5e5e5;
    border-radius: 10px;
    transition: 0.3s ease;
    overflow: hidden;
    background: #fff;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
}
.product-card .card-body {
    padding: 22px;
}
.product-name {
    font-size: 19px;
    font-weight: 700;
    color: #315c32;
    margin-bottom: 12px;
    text-transform: uppercase;
}
.product-price {
    display: inline-block;
    color: #218838;
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 10px;
}
.product-description {
    color: #555;
    line-height: 1.6;
    min-height: 65px;
}
.product-info {
    color: #555;
    margin-bottom: 8px;
    word-break: break-word;
}
.purchase-btn {
    display: inline-block;
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    font-weight: 600;
    margin-top: 10px;
}
</style>

<div class="container mt-4">

    <h3 class="text-center products-heading">
        <span>Agro Products</span>
    </h3>

    <?php if (!empty($_SESSION["product_message"])): ?>
        <div class="alert alert-success">
            <?php
            echo htmlspecialchars($_SESSION["product_message"]);
            unset($_SESSION["product_message"]);
            ?>
        </div>
    <?php endif; ?>

    <?php if (in_array(($_SESSION["role"] ?? ""), ["farmer", "admin"], true)): ?>
        <div class="text-center mb-4">
            <a href="add_product.php" class="btn btn-success">
                <i class="fa fa-plus"></i> Add Agro Product
            </a>
        </div>
    <?php endif; ?>

    <div class="row">

        <?php if (empty($products)): ?>
            <div class="col-12 text-center">
                <p>No agro products available yet.</p>
            </div>
        <?php endif; ?>

        <?php foreach ($products as $p): ?>
            <div class="col-sm-4 mb-4">

                <div class="card product-card h-100">
                    <div class="card-body d-flex flex-column">

                        <h5 class="product-name">
                            <?php echo htmlspecialchars($p["productname"]); ?>
                        </h5>

                        <div class="product-price">
                            Price: &#8377;<?php echo htmlspecialchars($p["price"]); ?>
                        </div>

                        <hr>

                        <p class="product-description">
                            <?php echo nl2br(htmlspecialchars($p["productdesc"])); ?>
                        </p>

                        <p class="product-info">
                            <i class="fa fa-user"></i>
                            <b>Owner:</b>
                            <?php echo htmlspecialchars($p["username"]); ?>
                        </p>

                        <p class="product-info">
                            <i class="fa fa-envelope"></i>
                            <b>Email:</b>
                            <?php echo htmlspecialchars($p["email"]); ?>
                        </p>

                        <?php if (($_SESSION["role"] ?? "") === "admin" || (($_SESSION["role"] ?? "") === "farmer" && ($_SESSION["email"] ?? "") === $p["email"])): ?>
                            <div class="mt-3">
                                <a href="edit_product.php?pid=<?php echo (int)$p["pid"]; ?>"
                                   class="btn btn-primary btn-sm">
                                    <i class="fa fa-edit"></i> Edit
                                </a>

                                <form method="POST" action="delete_product.php" style="display:inline;">
                                    <input type="hidden" name="pid" value="<?php echo (int)$p["pid"]; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to delete this product?');">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>

                        <?php
                        $subject = "Enquiry for " . $p["productname"];
                        $body = "Hello " . $p["username"] . ",\n\nI am interested in purchasing " . $p["productname"] . ".\nPrice: Rs. " . $p["price"] . ".\nPlease share more details about this product.\n\nThank you.";
                        $gmailUrl = "https://mail.google.com/mail/?view=cm&fs=1&to=" .
                            rawurlencode($p["email"]) .
                            "&su=" . rawurlencode($subject) .
                            "&body=" . rawurlencode($body);
                        ?>

                       <?php if (strtolower(trim($_SESSION["role"] ?? "")) === "customer"): ?>

                            <form method="POST" action="place_order.php" class="mt-auto">
                                <input type="hidden" name="pid"
                                       value="<?php echo (int)$p["pid"]; ?>">

                                <label class="form-label mt-2">Quantity</label>
                                <input type="number" name="quantity"
                                       class="form-control" value="1"
                                       min="1" max="1000" required>

                                <button type="submit"
                                        class="btn btn-primary purchase-btn">
                                    <i class="fa fa-shopping-cart"></i>
                                    Place Order
                                </button>
                            </form>

                            <a href="<?php echo htmlspecialchars($gmailUrl); ?>"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-success purchase-btn">
                                <i class="fa fa-envelope"></i>
                                Enquire Farmer
                            </a>

                        <?php elseif (empty($_SESSION["role"])): ?>
                            <a href="login.php"
                               class="btn btn-success purchase-btn mt-auto">
                                Login to Purchase
                            </a>
                        <?php endif; ?>

                    </div>
                </div>

            </div>
        <?php endforeach; ?>

    </div>
</div>




