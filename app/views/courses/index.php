<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Manage Courses</h2>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($data['courses'])): ?>
                    <tr>
                        <td colspan="3" style="text-align: center; padding: 2rem;">No courses found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($data['courses'] as $course): ?>
                    <tr>
                        <td><span class="badge" style="background: var(--primary-light); color: var(--primary);"><?php echo $course->code; ?></span></td>
                        <td><strong><?php echo $course->name; ?></strong></td>
                        <td><?php echo $course->description; ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
