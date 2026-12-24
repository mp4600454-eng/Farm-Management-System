<div class="container mt-4">

    <h3 class="text-center bg-success text-white">
        <span>Edit Farmer Details</span>
    </h3>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <br>

    <div class="row">
        <div class="col-md-4"></div>

        <div class="col-md-4">

            <form action="edit_farmer.php?rid=<?php echo urlencode($farmer['rid']); ?>" method="post">

                <div class="form-group">
                    <label for="farmername">Farmer Name</label>
                    <input type="text" class="form-control"
                           name="farmername" id="farmername"
                           value="<?php echo htmlspecialchars($farmer['farmername']); ?>" required>
                </div>
                <br>

                <div class="form-group">
                    <label for="adharnumber">Aadhaar Number</label>
                    <input type="text" class="form-control"
                           name="adharnumber" id="adharnumber"
                           maxlength="12"
                           value="<?php echo htmlspecialchars($farmer['adharnumber']); ?>" required>
                </div>
                <br>

                <div class="form-group">
                    <label for="age">Age</label>
                    <input type="number" class="form-control"
                           name="age" id="age" min="18" max="100"
                           value="<?php echo htmlspecialchars($farmer['age']); ?>" required>
                </div>
                <br>

                <div class="form-group">
                    <select class="form-control" id="gender" name="gender" required>
                        <option value="male" <?php echo $farmer['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                        <option value="female" <?php echo $farmer['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                    </select>
                </div>
                <br>

                <div class="form-group">
                    <label for="phonenumber">Phone Number</label>
                    <input type="text" class="form-control"
                           name="phonenumber" id="phonenumber"
                           maxlength="10"
                           value="<?php echo htmlspecialchars($farmer['phonenumber']); ?>" required>
                </div>
                <br>

                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" class="form-control"
                           name="address" id="address"
                           value="<?php echo htmlspecialchars($farmer['address']); ?>" required>
                </div>
                <br>

                <div class="form-group">
                    <select class="form-control" id="farmingtype" name="farmingtype" required>
                        <option value="">Select Farming</option>

                        <?php foreach ($farmingTypes as $type): ?>
                            <option value="<?php echo htmlspecialchars($type); ?>"
                                <?php echo $farmer['farming'] === $type ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($type); ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>
                <br>

                <button type="submit" class="btn btn-success btn-sm btn-block">
                    Submit Record
                </button>

            </form>

            <br><br>

        </div>

        <div class="col-md-4"></div>
    </div>
</div>
