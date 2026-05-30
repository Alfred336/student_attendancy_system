<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Mark Attendance</h2>
        <a href="<?php echo URLROOT; ?>/attendancecontroller" class="btn btn-primary btn-sm" style="background: var(--gray); color: white;">
            <i class="fas fa-arrow-left"></i> Change Class
        </a>
    </div>
    
    <div class="card-body" style="padding: 1.5rem; background: var(--gray-light); border-bottom: 1px solid var(--border);">
        <strong>Date:</strong> <?php echo date('d M Y', strtotime($data['date'])); ?> |
        <strong>Class ID:</strong> <?php echo $data['class_id']; ?> |
        <strong>Course ID:</strong> <?php echo $data['course_id']; ?>
    </div>

    <form action="<?php echo URLROOT; ?>/attendancecontroller/take" method="POST">
        <input type="hidden" name="date" value="<?php echo $data['date']; ?>">
        <input type="hidden" name="class_id" value="<?php echo $data['class_id']; ?>">
        <input type="hidden" name="course_id" value="<?php echo $data['course_id']; ?>">
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Reg Number</th>
                        <th>Student Name</th>
                        <th>Attendance Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($data['students'])): ?>
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 2rem;">No students found for this class and course.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($data['students'] as $student): ?>
                        <tr>
                            <td><strong><?php echo $student->registration_number; ?></strong></td>
                            <td><?php echo $student->full_name; ?></td>
                            <td>
                                <div style="display: flex; gap: 1rem;">
                                    <label style="cursor: pointer; display: flex; align-items: center; gap: 5px;">
                                        <input type="radio" name="status[<?php echo $student->student_id; ?>]" value="Present" <?php echo ($student->status == 'Present' || empty($student->status)) ? 'checked' : ''; ?> required>
                                        <span class="badge present">Present</span>
                                    </label>
                                    
                                    <label style="cursor: pointer; display: flex; align-items: center; gap: 5px;">
                                        <input type="radio" name="status[<?php echo $student->student_id; ?>]" value="Absent" <?php echo ($student->status == 'Absent') ? 'checked' : ''; ?>>
                                        <span class="badge absent">Absent</span>
                                    </label>
                                    
                                    <label style="cursor: pointer; display: flex; align-items: center; gap: 5px;">
                                        <input type="radio" name="status[<?php echo $student->student_id; ?>]" value="Late" <?php echo ($student->status == 'Late') ? 'checked' : ''; ?>>
                                        <span class="badge late">Late</span>
                                    </label>
                                    
                                    <label style="cursor: pointer; display: flex; align-items: center; gap: 5px;">
                                        <input type="radio" name="status[<?php echo $student->student_id; ?>]" value="Excused" <?php echo ($student->status == 'Excused') ? 'checked' : ''; ?>>
                                        <span class="badge excused">Excused</span>
                                    </label>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if(!empty($data['students'])): ?>
        <div style="padding: 1.5rem; text-align: right; background: var(--gray-light); border-top: 1px solid var(--border);">
            <button type="submit" name="save_attendance" class="btn btn-success">
                <i class="fas fa-save"></i> Save Attendance
            </button>
        </div>
        <?php endif; ?>
    </form>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
