<h3 class="text-center bg-success text-white">
    <span>Farmers Triggers Records</span>
</h3>

<br>

<div class="container mt-4" style="overflow-x:auto;">
    <table class="table">
        <thead class="thead-light">
            <tr>
                <th scope="col">FARMER ID</th>
                <th scope="col">ACTION</th>
                <th scope="col">TIMESTAMP</th>
            </tr>
        </thead>

        <tbody>
            <?php if (count($records) > 0): ?>
                <?php foreach ($records as $post): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($post["fid"]); ?></td>
                        <td><?php echo htmlspecialchars($post["action"]); ?></td>
                        <td><?php echo htmlspecialchars($post["timestamp"]); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="text-center">
                        No trigger records found.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
