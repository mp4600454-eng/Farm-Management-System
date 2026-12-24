<div class="container mt-4">

    <h3 class="text-center bg-success text-white">
        <span>Add Farming</span>
    </h3>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-warning">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <br>

    <div class="row">
        <div class="col-md-4"></div>

        <div class="col-md-4">

            <form action="farming.php" method="post">

                <div class="form-group">
                    <label for="farming">Enter Farming Type</label>
                    <input type="text" class="form-control"
                           name="farming" id="farming"
                           maxlength="200" required>
                </div>

                <br>

                <button type="submit" class="btn btn-success btn-sm btn-block">
                    Add Farming
                </button>

            </form>

            <br><br>

        </div>

        <div class="col-md-4"></div>
    </div>
</div>
