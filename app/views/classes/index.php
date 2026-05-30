<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Manage Classes</h2>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Class Name</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($data['classes'])): ?>
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 2rem;">No classes found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($data['classes'] as $class): ?>
                    <tr>
                        <td><?php echo $class->id; ?></td>
                        <td><strong><?php echo $class->name; ?></strong></td>
                        <td><?php echo $class->description; ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
