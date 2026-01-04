<?php
require_once 'includes/db_connect.php';
require_once 'includes/session.php';

requireLogin();

$user = getCurrentUser();

// Redirect to appropriate dashboard based on user type
if (isAdmin()) {
    header("Location: admin_home.php");
    exit();
} else {
    header("Location: user_home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DTR System - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-3">
                <div class="text-center mb-4">
                    <img src="assets/images/<?php echo htmlspecialchars($user['profile_picture']); ?>" 
                         alt="Profile Picture" 
                         class="profile-picture img-fluid mb-3">
                    <h5 class="text-white mb-1"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h5>
                    <small class="text-light"><?php echo ucfirst(htmlspecialchars($user['user_type'])); ?></small>
                </div>
                
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#"><i class="fas fa-home me-2"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#"><i class="fas fa-clock me-2"></i>Time In/Out</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                    </li>
                </ul>
                
                <?php if ($user['user_type'] === 'admin'): ?>
                <hr class="text-light">
                <h6 class="text-uppercase text-light small mt-3">Admin Panel</h6>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="admin_dashboard.php"><i class="fas fa-users me-2"></i>Manage Users</a>
                    </li>
                </ul>
                <?php endif; ?>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="container-fluid py-4">
                    <div class="row mb-4">
                        <div class="col-12">
                            <h2 class="mb-0">Welcome, <?php echo htmlspecialchars($user['first_name']); ?>!</h2>
                            <p class="text-muted">DTR System Dashboard</p>
                        </div>
                    </div>
                    
                    <!-- User Profile Card -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card user-card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-2 text-center">
                                            <img src="assets/images/<?php echo htmlspecialchars($user['profile_picture']); ?>" 
                                                 alt="Profile Picture" 
                                                 class="profile-picture img-fluid">
                                        </div>
                                        <div class="col-md-10">
                                            <h3 class="text-white"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h3>
                                            <div class="row mt-3">
                                                <div class="col-md-4">
                                                    <strong class="text-light">Username:</strong>
                                                    <p class="text-white"><?php echo htmlspecialchars($user['username']); ?></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong class="text-light">Email:</strong>
                                                    <p class="text-white"><?php echo htmlspecialchars($user['email']); ?></p>
                                                </div>
                                                <div class="col-md-4">
                                                    <strong class="text-light">User Type:</strong>
                                                    <p class="text-white"><?php echo ucfirst(htmlspecialchars($user['user_type'])); ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Dashboard Cards -->
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="card dashboard-card bg-primary text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-clock fa-2x mb-2"></i>
                                    <h5>Time In</h5>
                                    <p>Record Time In</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card dashboard-card bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-clock fa-2x mb-2"></i>
                                    <h5>Time Out</h5>
                                    <p>Record Time Out</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card dashboard-card bg-info text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-history fa-2x mb-2"></i>
                                    <h5>Records</h5>
                                    <p>View DTR Records</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card dashboard-card bg-warning text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-chart-bar fa-2x mb-2"></i>
                                    <h5>Reports</h5>
                                    <p>Generate Reports</p>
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