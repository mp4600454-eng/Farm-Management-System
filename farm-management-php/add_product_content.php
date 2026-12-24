<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4" style="color:#2d572c;">
                        Add Agro Product
                    </h3>

                    <?php if ($error !== ""): ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="add_product.php">
                        <div class="form-group mb-3">
                            <label>Farmer Name</label>
                            <input type="text" class="form-control"
                                   value="<?php echo htmlspecialchars($_SESSION["username"]); ?>"
                                   readonly>
                        </div>

                        <div class="form-group mb-3">
                            <label>Farmer Email</label>
                            <input type="email" class="form-control"
                                   value="<?php echo htmlspecialchars($_SESSION["email"]); ?>"
                                   readonly>
                        </div>

                        <div class="form-group mb-3">
                            <label>Product Name</label>
                            <input type="text" name="productname" class="form-control"
                                   maxlength="100" required>
                        </div>

                        <div class="form-group mb-3">
                            <label>Product Description</label>
                            <textarea name="productdesc" class="form-control"
                                      rows="4" required></textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label>Price (₹)</label>
                            <input type="number" name="price" class="form-control"
                                   min="0" step="1" required>
                        </div>

                        <button type="submit" class="btn btn-success btn-block">
                            Add Product
                        </button>

                        <a href="products.php" class="btn btn-secondary btn-block mt-2">
                            Back to Products
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
