        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-graduation-cap"></i> SAS System</h3>
            </div>
            
            <ul class="sidebar-menu">
                <li>
                    <a href="<?php echo URLROOT; ?>/dashboard">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                
                <?php if(Auth::hasPermission('view_student')): ?>
                <li>
                    <a href="<?php echo URLROOT; ?>/studentcontroller">
                        <i class="fas fa-user-graduate"></i> Students
                    </a>
                </li>
                <?php endif; ?>

                <li>
                    <a href="<?php echo URLROOT; ?>/classcontroller">
                        <i class="fas fa-chalkboard"></i> Classes
                    </a>
                </li>

                <li>
                    <a href="<?php echo URLROOT; ?>/coursecontroller">
                        <i class="fas fa-book"></i> Courses
                    </a>
                </li>

                <?php if(Auth::hasPermission('take_attendance')): ?>
                <li>
                    <a href="<?php echo URLROOT; ?>/attendancecontroller">
                        <i class="fas fa-clipboard-check"></i> Take Attendance
                    </a>
                </li>
                <?php endif; ?>

                <?php if(Auth::hasPermission('view_reports')): ?>
                <li>
                    <a href="<?php echo URLROOT; ?>/reportcontroller">
                        <i class="fas fa-chart-bar"></i> Reports
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </aside>

        <!-- Main Content Wrapper -->
        <main class="main-content">
            <!-- Topbar -->
            <header class="topbar">
                <div class="user-profile">
                    <div class="user-info">
                        <span class="user-name"><?php echo $_SESSION['username'] ?? 'User'; ?></span>
                        <span class="user-role"><?php echo $_SESSION['role_name'] ?? 'Role'; ?></span>
                    </div>
                    <a href="<?php echo URLROOT; ?>/auth/logout" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </header>
            
            <div class="content-wrapper">
