<?php
require_once 'includes/db_connect.php';
require_once 'includes/session.php';

requireLogin();
requireAdmin();

$user = getCurrentUser();

// Get users for filtering
$stmt = $pdo->query("SELECT id, username, first_name, last_name, user_type FROM users WHERE is_active = 1 ORDER BY user_type, first_name");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// For this demo, we'll create sample time records
// In a real system, you would have a time_records table
$sample_records = [
    ['id' => 1, 'username' => 'admin', 'name' => 'System Administrator', 'user_type' => 'admin', 'time_in' => '08:00 AM', 'time_out' => '05:00 PM', 'date' => '2026-01-03'],
    ['id' => 2, 'username' => 'faculty', 'name' => 'John Doe', 'user_type' => 'faculty', 'time_in' => '08:15 AM', 'time_out' => '04:45 PM', 'date' => '2026-01-03'],
    ['id' => 3, 'username' => 'jane_smith', 'name' => 'Jane Smith', 'user_type' => 'faculty', 'time_in' => '07:45 AM', 'time_out' => '05:15 PM', 'date' => '2026-01-03'],
    ['id' => 4, 'username' => 'bob_wilson', 'name' => 'Bob Wilson', 'user_type' => 'faculty', 'time_in' => '08:30 AM', 'time_out' => '05:00 PM', 'date' => '2026-01-03'],
    ['id' => 5, 'username' => 'mary_johnson', 'name' => 'Mary Johnson', 'user_type' => 'faculty', 'time_in' => '08:00 AM', 'time_out' => '04:30 PM', 'date' => '2026-01-03'],
];

// Apply filters if form submitted
$filtered_records = $sample_records;
if (isset($_POST['filter_records'])) {
    $date_filter = $_POST['date_filter'] ?? '';
    $user_filter = $_POST['user_filter'] ?? 'all';
    
    $filtered_records = array_filter($sample_records, function($record) use ($date_filter, $user_filter) {
        $match = true;
        
        if ($date_filter && $record['date'] !== $date_filter) {
            $match = false;
        }
        
        if ($user_filter !== 'all' && $record['user_type'] !== $user_filter) {
            $match = false;
        }
        
        return $match;
    });
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time Records - DTR System</title>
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
                        <a class="nav-link active" href="admin_time_records.php"><i class="fas fa-clock me-2"></i>Time Records</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_settings.php"><i class="fas fa-cog me-2"></i>System Settings</a>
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
                            <h2 class="mb-0">Time Records</h2>
                            <p class="text-muted">View and manage time records for all users</p>
                        </div>
                    </div>
                    
                    <!-- Filters -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Records</h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="date_filter" class="form-label">Date</label>
                                                <input type="date" class="form-control" id="date_filter" name="date_filter" value="<?php echo isset($_POST['date_filter']) ? htmlspecialchars($_POST['date_filter']) : ''; ?>">
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="user_filter" class="form-label">User Type</label>
                                                <select class="form-control" id="user_filter" name="user_filter">
                                                    <option value="all" <?php echo (!isset($_POST['user_filter']) || $_POST['user_filter'] == 'all') ? 'selected' : ''; ?>>All Types</option>
                                                    <option value="admin" <?php echo (isset($_POST['user_filter']) && $_POST['user_filter'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                                                    <option value="faculty" <?php echo (isset($_POST['user_filter']) && $_POST['user_filter'] == 'faculty') ? 'selected' : ''; ?>>Faculty</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3 d-flex align-items-end">
                                                <button type="submit" name="filter_records" class="btn btn-primary w-100">
                                                    <i class="fas fa-search me-2"></i>Filter Records
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Time Records Table -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="fas fa-table me-2"></i>Time Records</h5>
                                    <div>
                                        <button class="btn btn-success btn-sm">
                                            <i class="fas fa-file-excel me-1"></i> Export Excel
                                        </button>
                                        <button class="btn btn-info btn-sm ms-2">
                                            <i class="fas fa-print me-1"></i> Print
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Username</th>
                                                    <th>Name</th>
                                                    <th>User Type</th>
                                                    <th>Date</th>
                                                    <th>Time In</th>
                                                    <th>Time Out</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($filtered_records as $record): ?>
                                                <tr>
                                                    <td><?php echo $record['id']; ?></td>
                                                    <td><?php echo htmlspecialchars($record['username']); ?></td>
                                                    <td><?php echo htmlspecialchars($record['name']); ?></td>
                                                    <td><span class="badge bg-<?php echo $record['user_type'] === 'admin' ? 'danger' : 'primary'; ?>"><?php echo ucfirst(htmlspecialchars($record['user_type'])); ?></span></td>
                                                    <td><?php echo htmlspecialchars($record['date']); ?></td>
                                                    <td><?php echo htmlspecialchars($record['time_in']); ?></td>
                                                    <td><?php echo htmlspecialchars($record['time_out']); ?></td>
                                                    <td><span class="badge bg-success">Completed</span></td>
                                                    <td>
                                                        <button class="btn btn-sm btn-info" title="View Details">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                                
                                                <?php if (empty($filtered_records)): ?>
                                                <tr>
                                                    <td colspan="9" class="text-center text-muted">No records found for the selected filters.</td>
                                                </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Summary Cards -->
                    <div class="row mt-4">
                        <div class="col-md-3 mb-3">
                            <div class="card bg-primary text-white text-center">
                                <div class="card-body">
                                    <h3><?php echo count($filtered_records); ?></h3>
                                    <p class="mb-0">Total Records</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-success text-white text-center">
                                <div class="card-body">
                                    <h3><?php echo count(array_filter($filtered_records, function($r) { return $r['user_type'] === 'admin'; })); ?></h3>
                                    <p class="mb-0">Admin Records</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-info text-white text-center">
                                <div class="card-body">
                                    <h3><?php echo count(array_filter($filtered_records, function($r) { return $r['user_type'] === 'faculty'; })); ?></h3>
                                    <p class="mb-0">Faculty Records</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white text-center">
                                <div class="card-body">
                                    <h3>8.0</h3>
                                    <p class="mb-0">Avg. Hours/Day</p>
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