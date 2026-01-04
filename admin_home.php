<?php
require_once 'includes/db_connect.php';
require_once 'includes/session.php';

requireLogin();
requireAdmin();

$user = getCurrentUser();

// Get dashboard statistics
$stmt = $pdo->query("SELECT COUNT(*) as total_users FROM users WHERE is_active = 1");
$total_users = $stmt->fetch(PDO::FETCH_ASSOC)['total_users'];

$stmt = $pdo->query("SELECT COUNT(*) as total_admins FROM users WHERE user_type = 'admin' AND is_active = 1");
$total_admins = $stmt->fetch(PDO::FETCH_ASSOC)['total_admins'];

$stmt = $pdo->query("SELECT COUNT(*) as total_faculty FROM users WHERE user_type = 'faculty' AND is_active = 1");
$total_faculty = $stmt->fetch(PDO::FETCH_ASSOC)['total_faculty'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - DTR System</title>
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
                        <a class="nav-link active" href="admin_home.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_dashboard.php"><i class="fas fa-users me-2"></i>Manage Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_time_records.php"><i class="fas fa-clock me-2"></i>Time Records</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_reports.php"><i class="fas fa-chart-bar me-2"></i>Reports</a>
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
                            <h2 class="mb-0">Admin Dashboard</h2>
                            <p class="text-muted">Welcome back, <?php echo htmlspecialchars($user['first_name']); ?>!</p>
                        </div>
                    </div>
                    
                    <!-- Admin Dashboard Stats -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card bg-primary text-white text-center">
                                <div class="card-body">
                                    <i class="fas fa-users fa-2x mb-2"></i>
                                    <h3><?php echo $total_users; ?></h3>
                                    <p class="mb-0">Total Users</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-success text-white text-center">
                                <div class="card-body">
                                    <i class="fas fa-user-tie fa-2x mb-2"></i>
                                    <h3><?php echo $total_admins; ?></h3>
                                    <p class="mb-0">Admins</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-info text-white text-center">
                                <div class="card-body">
                                    <i class="fas fa-chalkboard-teacher fa-2x mb-2"></i>
                                    <h3><?php echo $total_faculty; ?></h3>
                                    <p class="mb-0">Faculty</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white text-center">
                                <div class="card-body">
                                    <i class="fas fa-clock fa-2x mb-2"></i>
                                    <h3>0</h3>
                                    <p class="mb-0">Active Today</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3 mb-2">
                                            <a href="admin_dashboard.php" class="btn btn-primary w-100">
                                                <i class="fas fa-users me-2"></i>Manage Users
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="admin_reports.php" class="btn btn-success w-100">
                                                <i class="fas fa-chart-bar me-2"></i>Generate Report
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="admin_time_records.php" class="btn btn-info w-100">
                                                <i class="fas fa-clock me-2"></i>View Time Records
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="admin_settings.php" class="btn btn-warning w-100">
                                                <i class="fas fa-cog me-2"></i>System Settings
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Activity -->
                    <div class="row">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Activity</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-center text-muted">No recent activity to display.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-user-check me-2"></i>Active Users</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-center text-muted">No active users to display.</p>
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