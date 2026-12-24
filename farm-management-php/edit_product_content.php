<div class="container mt-4 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h3 class="text-center mb-4" style="color:#2d572c;">
                        Edit Agro Product
                    </h3>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="edit_product.php?pid=<?php echo (int)$product['pid']; ?>">

                        <div class="form-group mb-3">
                            <label>Product Name</label>
                            <input type="text" name="productname"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($product['productname']); ?>"
                                   maxlength="100" required>
                        </div>

                        <div class="form-group mb-3">
                            <label>Product Description</label>
                            <textarea name="productdesc"
                                      class="form-control"
                                      rows="4" required><?php echo htmlspecialchars($product['productdesc']); ?></textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label>Price (?)</label>
                            <input type="number" name="price"
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($product['price']); ?>"
                                   min="0" step="1" required>
                        </div>

                        <button type="submit" class="btn btn-success btn-block">
                            Update Product
                        </button>

                        <a href="products.php" class="btn btn-secondary btn-block mt-2">
                            Cancel
                        </a>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
