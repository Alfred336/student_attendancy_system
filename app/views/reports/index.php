<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">View Reports</h2>
    </div>
    <div class="card-body" style="padding: 2rem; border-bottom: 1px solid var(--border);">
        <form action="<?php echo URLROOT; ?>/reportcontroller/index" method="POST">
            <div class="form-row" style="align-items: flex-end;">
                <div class="form-col">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="<?php echo $data['date']; ?>" required>
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Course</label>
                        <select name="course_id" class="form-control" required>
                            <option value="">Select Course</option>
                            <?php foreach($data['courses'] as $course): ?>
                                <option value="<?php echo $course->id; ?>" <?php echo ($data['course_id'] == $course->id) ? 'selected' : ''; ?>><?php echo $course->name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Class</label>
                        <select name="class_id" class="form-control" required>
                            <option value="">Select Class</option>
                            <?php foreach($data['classes'] as $class): ?>
                                <option value="<?php echo $class->id; ?>" <?php echo ($data['class_id'] == $class->id) ? 'selected' : ''; ?>><?php echo $class->name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div>
                    <button type="submit" class="btn btn-primary" style="height: 48px;">
                        <i class="fas fa-filter"></i> Generate Report
                    </button>
                </div>
            </div>
        </form>
    </div>

    <?php if($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Reg Number</th>
                    <th>Student Name</th>
                    <th>Status</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($data['records'])): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; padding: 2rem;">No attendance records found for this date.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($data['records'] as $record): ?>
                    <tr>
                        <td><strong><?php echo $record->registration_number; ?></strong></td>
                        <td><?php echo $record->full_name; ?></td>
                        <td>
                            <?php 
                                $badgeClass = strtolower($record->status);
                                echo "<span class='badge {$badgeClass}'>{$record->status}</span>";
                            ?>
                        </td>
                        <td><?php echo date('d M Y H:i', strtotime($record->created_at)); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
