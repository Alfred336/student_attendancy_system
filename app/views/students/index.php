<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Manage Students</h2>
        <?php if(Auth::hasPermission('create_student')): ?>
        <a href="<?php echo URLROOT; ?>/studentcontroller/create" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add New Student
        </a>
        <?php endif; ?>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Reg Number</th>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Course</th>
                    <th>Gender</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($data['students'])): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 2rem;">No students found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($data['students'] as $student): ?>
                    <tr>
                        <td><strong><?php echo $student->registration_number; ?></strong></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div>
                                    <div style="font-weight: 500; color: var(--dark);"><?php echo $student->full_name; ?></div>
                                    <div style="font-size: 0.8rem; color: var(--gray);"><?php echo $student->email; ?></div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge" style="background: var(--gray-light); color: var(--dark);"><?php echo $student->class_name; ?></span></td>
                        <td><?php echo $student->course_name; ?></td>
                        <td><?php echo $student->gender; ?></td>
                        <td>
                            <div class="action-links">
                                <?php if(Auth::hasPermission('edit_student')): ?>
                                <a href="<?php echo URLROOT; ?>/studentcontroller/edit/<?php echo $student->id; ?>" class="action-btn edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php endif; ?>
                                
                                <?php if(Auth::hasPermission('delete_student')): ?>
                                <form action="<?php echo URLROOT; ?>/studentcontroller/delete/<?php echo $student->id; ?>" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                    <button type="submit" class="action-btn delete" style="border: none; cursor: pointer;" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
