<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Add New Student</h2>
        <a href="<?php echo URLROOT; ?>/studentcontroller" class="btn btn-primary btn-sm" style="background: var(--gray); color: white;">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
    <div class="card-body" style="padding: 2rem;">
        
        <?php if(!empty($data['error'])): ?>
            <div class="alert alert-danger"><?php echo $data['error']; ?></div>
        <?php endif; ?>

        <form action="<?php echo URLROOT; ?>/studentcontroller/create" method="POST">
            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Registration Number <span style="color:red">*</span></label>
                        <input type="text" name="registration_number" class="form-control" value="<?php echo $data['registration_number']; ?>" required>
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Full Name <span style="color:red">*</span></label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo $data['full_name']; ?>" required>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $data['email']; ?>">
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?php echo $data['phone']; ?>">
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Gender <span style="color:red">*</span></label>
                        <select name="gender" class="form-control" required>
                            <option value="">Select Gender</option>
                            <option value="Male" <?php echo ($data['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($data['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo ($data['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Date of Birth <span style="color:red">*</span></label>
                        <input type="date" name="dob" class="form-control" value="<?php echo $data['dob']; ?>" required>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Course <span style="color:red">*</span></label>
                        <select name="course_id" class="form-control" required>
                            <option value="">Select Course</option>
                            <?php foreach($data['courses'] as $course): ?>
                                <option value="<?php echo $course->id; ?>" <?php echo ($data['course_id'] == $course->id) ? 'selected' : ''; ?>>
                                    <?php echo $course->name; ?> (<?php echo $course->code; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-col">
                    <div class="form-group">
                        <label class="form-label">Class <span style="color:red">*</span></label>
                        <select name="class_id" class="form-control" required>
                            <option value="">Select Class</option>
                            <?php foreach($data['classes'] as $class): ?>
                                <option value="<?php echo $class->id; ?>" <?php echo ($data['class_id'] == $class->id) ? 'selected' : ''; ?>>
                                    <?php echo $class->name; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3"><?php echo $data['address']; ?></textarea>
            </div>

            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Save Student
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
