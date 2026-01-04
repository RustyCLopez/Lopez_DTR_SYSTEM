<?php
require_once 'includes/db_connect.php';
require_once 'includes/session.php';

requireLogin();

$user = getCurrentUser();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $confirm_username = trim($_POST['confirm_username']);
    
    if ($confirm_username !== $user['username']) {
        $error = 'Username confirmation does not match.';
    } else {
        try {
            // Delete the user account
            $stmt = $pdo->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
            if ($stmt->execute([$user['id']])) {
                // Unset all session variables
                $_SESSION = array();
                
                // Destroy the session
                session_destroy();
                
                $success = 'Your account has been successfully deleted.';
            } else {
                $error = 'Failed to delete account. Please try again.';
            }
        } catch (Exception $e) {
            $error = 'An error occurred while deleting your account.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account - DTR System</title>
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
                    <img src="<?php echo file_exists('assets/images/profile_pics/' . htmlspecialchars($user['profile_picture'])) ? 'assets/images/profile_pics/' . htmlspecialchars($user['profile_picture']) : 'assets/images/' . htmlspecialchars($user['profile_picture']); ?>" 
                         alt="Profile Picture" 
                         class="rounded-circle mb-3" style="width: 60px; height: 60px; object-fit: cover;">
                    <h5 class="text-white mb-1"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h5>
                    <small class="text-light"><?php echo ucfirst(htmlspecialchars($user['user_type'])); ?></small>
                </div>
                
                <ul class="nav flex-column">
                    <?php if (isAdmin()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_home.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_time_records.php"><i class="fas fa-clock me-2"></i>Time Records</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_dashboard.php"><i class="fas fa-users me-2"></i>Manage Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="user_home.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_home.php"><i class="fas fa-clock me-2"></i>Time In/Out</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="profile.php"><i class="fas fa-user me-2"></i>Profile</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="container-fluid py-4">
                    <div class="row mb-4">
                        <div class="col-12">
                            <h2 class="mb-0">Delete Account</h2>
                            <p class="text-muted">Permanently delete your account</p>
                        </div>
                    </div>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                            <br><br>
                            <a href="login.php" class="btn btn-primary">Go to Login</a>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="card danger-card">
                                    <div class="card-header bg-danger text-white">
                                        <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Warning: Account Deletion</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="alert alert-warning">
                                            <i class="fas fa-exclamation-circle me-2"></i>
                                            <strong>Important:</strong> This action cannot be undone. Once your account is deleted, all your data will be permanently removed.
                                        </div>
                                        
                                        <p><strong>Account to be deleted:</strong></p>
                                        <ul>
                                            <li>Username: <?php echo htmlspecialchars($user['username']); ?></li>
                                            <li>Email: <?php echo htmlspecialchars($user['email']); ?></li>
                                            <li>Name: <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></li>
                                        </ul>
                                        
                                        <form method="POST" action="">
                                            <div class="mb-3">
                                                <label for="confirm_username" class="form-label">To confirm deletion, type your username below:</label>
                                                <input type="text" class="form-control" id="confirm_username" name="confirm_username" required>
                                                <div class="form-text">Type your username: <strong><?php echo htmlspecialchars($user['username']); ?></strong></div>
                                            </div>
                                            
                                            <?php if ($error): ?>
                                                <div class="alert alert-danger" role="alert">
                                                    <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-danger account-delete-confirm">
                                                    <i class="fas fa-trash-alt me-2"></i>Delete Account
                                                </button>
                                                <a href="profile.php" class="btn btn-secondary">Cancel</a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Account Security</h6>
                                    </div>
                                    <div class="card-body">
                                        <p><i class="fas fa-shield-alt text-info me-2"></i>Secure deletion process</p>
                                        <p><i class="fas fa-lock text-info me-2"></i>Account will be deactivated immediately</p>
                                        <p><i class="fas fa-user-slash text-danger me-2"></i>Account cannot be recovered</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>