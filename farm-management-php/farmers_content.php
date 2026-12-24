<h3 class="text-center bg-success text-white">
    <span>Farmer Details</span>
</h3>

<?php if (!empty($_SESSION["farmer_message"])): ?>
    <div class="alert alert-success">
        <?php
        echo htmlspecialchars($_SESSION["farmer_message"]);
        unset($_SESSION["farmer_message"]);
        ?>
    </div>
<?php endif; ?>

<br>

<div class="container mt-3" style="overflow-x:auto;">
<table class="table">
    <thead class="thead-light">
        <tr>
            <th>RID</th>
            <th>FARMER NAME</th>
            <th>ADHAR NUMBER</th>
            <th>AGE</th>
            <th>GENDER</th>
            <th>PHONE NUMBER</th>
            <th>ADDRESS</th>
            <th>FARMING</th>
            <th>EDIT</th>
            <th>DELETE</th>
            <th>ADD AGRO PRODUCT</th>
        </tr>
    </thead>

    <tbody>
    <?php if (count($farmers) > 0): ?>
        <?php foreach ($farmers as $post): ?>
            <tr>
                <th><?php echo htmlspecialchars($post["rid"]); ?></th>
                <td><?php echo htmlspecialchars($post["farmername"]); ?></td>
                <td><?php echo "XXXX-XXXX-" . htmlspecialchars(substr($post["adharnumber"], -4)); ?></td>
                <td><?php echo htmlspecialchars($post["age"]); ?></td>
                <td><?php echo htmlspecialchars($post["gender"]); ?></td>
                <td><?php echo htmlspecialchars($post["phonenumber"]); ?></td>
                <td><?php echo htmlspecialchars($post["address"]); ?></td>
                <td><?php echo htmlspecialchars($post["farming"]); ?></td>

                <td>
                    <a href="edit_farmer.php?rid=<?php echo urlencode($post["rid"]); ?>">
                        <button class="btn btn-success">Edit</button>
                    </a>
                </td>

                <td>
                    <form action="delete_farmer.php" method="post"
                          onsubmit="return confirm('Are you sure to Delete data');">
                        <input type="hidden" name="rid"
                               value="<?php echo htmlspecialchars($post["rid"]); ?>">
                        <button type="submit" class="btn btn-success">Delete</button>
                    </form>
                </td>

                <td>
                    <a href="add_product.php">
                        <button class="btn btn-success">ADD</button>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="11" class="text-center">
                No farmer records found.
            </td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
