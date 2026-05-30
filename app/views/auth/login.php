<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo SITENAME; ?></title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h2>Welcome Back</h2>
            <p>Student Attendance Management System</p>
            
            <?php if(!empty($data['error'])): ?>
                <div class="alert alert-danger">
                    <?php echo $data['error']; ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo URLROOT; ?>/auth/login" method="POST">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">
                    Login <i class="fas fa-sign-in-alt"></i>
                </button>
            </form>

            <div style="margin-top: 2rem; color: var(--gray); font-size: 0.8rem; text-align: left; background: var(--gray-light); padding: 1rem; border-radius: var(--radius-sm);">
                <strong>Test Accounts:</strong><br>
                Admin: admin / password123<br>
                Teacher: teacher1 / password123<br>
                Student: student1 / password123
            </div>
        </div>
    </div>
</body>
</html>
