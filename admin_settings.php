<?php
require_once 'includes/db_connect.php';
require_once 'includes/session.php';

requireLogin();
requireAdmin();

$user = getCurrentUser();

// Handle system settings updates
$message = '';
if (isset($_POST['save_settings'])) {
    // In a real system, you would save settings to a database
    // For this demo, we'll just show a success message
    $message = 'System settings updated successfully!';
}

// For this demo, we'll create some sample settings
$settings = [
    'dtr_start_time' => '08:00 AM',
    'dtr_end_time' => '05:00 PM',
    'grace_period' => '15',
    'late_threshold' => '15',
    'overtime_threshold' => '8',
    'system_name' => 'DTR System',
    'allow_self_edit' => '1',
    'require_approval' => '0'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - DTR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Admin Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-3">
                <div class="text-center mb-4">
                    <img src="<?php echo file_exists('assets/images/profile_pics/' . htmlspecialchars($user['profile_picture'])) ? 'assets/images/profile_pics/' . htmlspecialchars($user['profile_picture']) : 'assets/images/' . htmlspecialchars($user['profile_picture']); ?>" 
                         alt="Profile Picture" 
                         class="rounded-circle mb-3 profile-picture" style="width: 60px; height: 60px; object-fit: cover;">
                    <h5 class="text-white mb-1"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h5>
                    <small class="text-light"><?php echo ucfirst(htmlspecialchars($user['user_type'])); ?></small>
                </div>
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="admin_home.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_dashboard.php"><i class="fas fa-users me-2"></i>Manage Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_reports.php"><i class="fas fa-chart-bar me-2"></i>Reports</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_time_records.php"><i class="fas fa-clock me-2"></i>Time Records</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="admin_settings.php"><i class="fas fa-cog me-2"></i>System Settings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                    </li>
                </ul>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="container-fluid py-4">
                    <div class="row mb-4">
                        <div class="col-12">
                            <h2 class="mb-0">System Settings</h2>
                            <p class="text-muted">Configure system-wide settings and preferences</p>
                        </div>
                    </div>
                    
                    <?php if ($message): ?>
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-2"></i><?php echo $message; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-cog me-2"></i>System Configuration</h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="system_name" class="form-label">System Name</label>
                                                    <input type="text" class="form-control" id="system_name" name="system_name" value="<?php echo htmlspecialchars($settings['system_name']); ?>">
                                                    <div class="form-text">Name of the DTR system</div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="dtr_start_time" class="form-label">Default Start Time</label>
                                                    <input type="time" class="form-control" id="dtr_start_time" name="dtr_start_time" value="<?php echo htmlspecialchars($settings['dtr_start_time']); ?>">
                                                    <div class="form-text">Default start time for DTR</div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="dtr_end_time" class="form-label">Default End Time</label>
                                                    <input type="time" class="form-control" id="dtr_end_time" name="dtr_end_time" value="<?php echo htmlspecialchars($settings['dtr_end_time']); ?>">
                                                    <div class="form-text">Default end time for DTR</div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="grace_period" class="form-label">Grace Period (minutes)</label>
                                                    <input type="number" class="form-control" id="grace_period" name="grace_period" value="<?php echo htmlspecialchars($settings['grace_period']); ?>">
                                                    <div class="form-text">Grace period before marking as late</div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="late_threshold" class="form-label">Late Threshold (minutes)</label>
                                                    <input type="number" class="form-control" id="late_threshold" name="late_threshold" value="<?php echo htmlspecialchars($settings['late_threshold']); ?>">
                                                    <div class="form-text">Minutes after start time to be considered late</div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label for="overtime_threshold" class="form-label">Overtime Threshold (hours)</label>
                                                    <input type="number" class="form-control" id="overtime_threshold" name="overtime_threshold" value="<?php echo htmlspecialchars($settings['overtime_threshold']); ?>">
                                                    <div class="form-text">Hours worked before overtime is calculated</div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" id="allow_self_edit" name="allow_self_edit" <?php echo $settings['allow_self_edit'] ? 'checked' : ''; ?>>
                                                        <label class="form-check-label" for="allow_self_edit">Allow Self-Edit of Records</label>
                                                    </div>
                                                    <div class="form-text">Allow users to edit their own time records</div>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" id="require_approval" name="require_approval" <?php echo $settings['require_approval'] ? 'checked' : ''; ?>>
                                                        <label class="form-check-label" for="require_approval">Require Approval for Changes</label>
                                                    </div>
                                                    <div class="form-text">Require admin approval for time record changes</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex justify-content-end">
                                            <button type="submit" name="save_settings" class="btn btn-primary">
                                                <i class="fas fa-save me-2"></i>Save Settings
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Additional Settings Sections -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-bell me-2"></i>Notification Settings</h5>
                                </div>
                                <div class="card-body">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="notify_time_in" checked>
                                        <label class="form-check-label" for="notify_time_in">Notify on Time In</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="notify_time_out" checked>
                                        <label class="form-check-label" for="notify_time_out">Notify on Time Out</label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="notify_late">
                                        <label class="form-check-label" for="notify_late">Notify on Late Arrival</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="notify_early_departure">
                                        <label class="form-check-label" for="notify_early_departure">Notify on Early Departure</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Security Settings</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label for="session_timeout" class="form-label">Session Timeout (minutes)</label>
                                        <input type="number" class="form-control" id="session_timeout" value="30">
                                        <div class="form-text">Time before session expires</div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="max_login_attempts" class="form-label">Max Login Attempts</label>
                                        <input type="number" class="form-control" id="max_login_attempts" value="5">
                                        <div class="form-text">Max failed login attempts before lockout</div>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="force_password_reset" checked>
                                        <label class="form-check-label" for="force_password_reset">Force Password Reset</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>