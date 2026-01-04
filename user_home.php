<?php
require_once 'includes/db_connect.php';
require_once 'includes/session.php';

requireLogin();
if (isAdmin()) {
    header("Location: admin_home.php");
    exit();
}

$user = getCurrentUser();

// Handle Time In/Out functionality
$time_in_msg = '';
$time_out_msg = '';

if (isset($_POST['time_in'])) {
    // In a real system, you would record the time in to a database
    // For this demo, we'll just show a message
    $time_in_msg = 'Time In recorded successfully at ' . date('h:i A');
}

if (isset($_POST['time_out'])) {
    // In a real system, you would record the time out to a database
    // For this demo, we'll just show a message
    $time_out_msg = 'Time Out recorded successfully at ' . date('h:i A');
}

// For demo purposes, set some sample data
$last_time_in = '08:00 AM';
$last_time_out = '05:00 PM';
$days_this_month = 22;
$total_hours = 176;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - DTR System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- User Sidebar -->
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
                        <a class="nav-link active" href="user_home.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-clock me-2"></i>Time In/Out</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-history me-2"></i>My Records</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-chart-line me-2"></i>My Reports</a>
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
                            <h2 class="mb-0">User Dashboard</h2>
                            <p class="text-muted">Welcome back, <?php echo htmlspecialchars($user['first_name']); ?>!</p>
                        </div>
                    </div>
                    
                    <!-- User Dashboard Stats -->
                    <div class="row mb-4">
                        <div class="col-md-3 mb-3">
                            <div class="card bg-primary text-white text-center">
                                <div class="card-body">
                                    <i class="fas fa-clock fa-2x mb-2"></i>
                                    <h3>08:00 AM</h3>
                                    <p class="mb-0">Last Time In</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-success text-white text-center">
                                <div class="card-body">
                                    <i class="fas fa-clock fa-2x mb-2"></i>
                                    <h3>05:00 PM</h3>
                                    <p class="mb-0">Last Time Out</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-info text-white text-center">
                                <div class="card-body">
                                    <i class="fas fa-calendar-day fa-2x mb-2"></i>
                                    <h3>22</h3>
                                    <p class="mb-0">Days This Month</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white text-center">
                                <div class="card-body">
                                    <i class="fas fa-user-clock fa-2x mb-2"></i>
                                    <h3>176</h3>
                                    <p class="mb-0">Total Hours</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Time In/Out Card -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Time In/Out</h5>
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($time_in_msg)): ?>
                                    <div class="alert alert-success" role="alert">
                                        <i class="fas fa-check-circle me-2"></i><?php echo $time_in_msg; ?>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($time_out_msg)): ?>
                                    <div class="alert alert-info" role="alert">
                                        <i class="fas fa-check-circle me-2"></i><?php echo $time_out_msg; ?>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <form method="POST" action="" class="row">
                                        <div class="col-md-6">
                                            <div class="text-center">
                                                <h4>Time In</h4>
                                                <p class="text-muted">Record your arrival time</p>
                                                <button type="submit" name="time_in" class="btn btn-success btn-lg">
                                                    <i class="fas fa-sign-in-alt me-2"></i>Time In
                                                </button>
                                                <p class="mt-2 text-muted">Last Time In: Today at <?php echo $last_time_in; ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="text-center">
                                                <h4>Time Out</h4>
                                                <p class="text-muted">Record your departure time</p>
                                                <button type="submit" name="time_out" class="btn btn-danger btn-lg">
                                                    <i class="fas fa-sign-out-alt me-2"></i>Time Out
                                                </button>
                                                <p class="mt-2 text-muted">Last Time Out: Today at <?php echo $last_time_out; ?></p>
                                            </div>
                                        </div>
                                    </form>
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
                                            <a href="user_records.php" class="btn btn-primary w-100">
                                                <i class="fas fa-history me-2"></i>My Records
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="user_reports.php" class="btn btn-success w-100">
                                                <i class="fas fa-chart-line me-2"></i>My Reports
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="user_schedule.php" class="btn btn-info w-100">
                                                <i class="fas fa-calendar-alt me-2"></i>My Schedule
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-2">
                                            <a href="profile.php" class="btn btn-warning w-100">
                                                <i class="fas fa-user me-2"></i>Update Profile
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Records -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Records</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-center text-muted">No recent records to display.</p>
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