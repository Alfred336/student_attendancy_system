<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Dashboard Overview</h2>
    </div>
</div>

<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-user-graduate"></i>
        </div>
        <div class="stat-details">
            <h4>Total Students</h4>
            <h2><?php echo $data['total_students']; ?></h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon info">
            <i class="fas fa-book"></i>
        </div>
        <div class="stat-details">
            <h4>Total Courses</h4>
            <h2><?php echo $data['total_courses']; ?></h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-chalkboard"></i>
        </div>
        <div class="stat-details">
            <h4>Total Classes</h4>
            <h2><?php echo $data['total_classes']; ?></h2>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title">Today's Attendance Stats</h2>
    </div>
    <div class="card-body" style="padding: 1.5rem;">
        <div class="dashboard-stats" style="margin-bottom: 0;">
            <div class="stat-card" style="box-shadow: none; border: 1px solid var(--border);">
                <div class="stat-icon success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-details">
                    <h4>Present</h4>
                    <h2><?php echo $data['today_stats']->present ?? 0; ?></h2>
                </div>
            </div>

            <div class="stat-card" style="box-shadow: none; border: 1px solid var(--border);">
                <div class="stat-icon" style="background: rgba(231, 76, 60, 0.1); color: var(--danger);">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-details">
                    <h4>Absent</h4>
                    <h2><?php echo $data['today_stats']->absent ?? 0; ?></h2>
                </div>
            </div>

            <div class="stat-card" style="box-shadow: none; border: 1px solid var(--border);">
                <div class="stat-icon" style="background: rgba(241, 196, 15, 0.1); color: var(--warning);">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-details">
                    <h4>Late</h4>
                    <h2><?php echo $data['today_stats']->late ?? 0; ?></h2>
                </div>
            </div>
            
            <div class="stat-card" style="box-shadow: none; border: 1px solid var(--border);">
                <div class="stat-icon info">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                <div class="stat-details">
                    <h4>Excused</h4>
                    <h2><?php echo $data['today_stats']->excused ?? 0; ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
