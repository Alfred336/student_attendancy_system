<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Take Attendance</h2>
    </div>
    <div class="card-body" style="padding: 2rem;">
        
        <?php if(isset($_SESSION['flash_msg'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['flash_msg']; unset($_SESSION['flash_msg']); ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo URLROOT; ?>/attendancecontroller/take" method="POST">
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
                                <option value="<?php echo $course->id; ?>"><?php echo $course->name; ?></option>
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
                                <option value="<?php echo $class->id; ?>"><?php echo $class->name; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div>
                    <button type="submit" name="search" class="btn btn-primary" style="height: 48px;">
                        <i class="fas fa-search"></i> Load Students
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
