<?php
require_once 'includes/db_connect.php';
require_once 'includes/session.php';

requireLogin();
requireAdmin();

$user = getCurrentUser();

// Get users for report filtering
$stmt = $pdo->query("SELECT id, username, first_name, last_name, user_type FROM users WHERE is_active = 1 ORDER BY user_type, first_name");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle report generation
$report_data = [];
if (isset($_POST['generate_report'])) {
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $user_filter = $_POST['user_filter'] ?? 'all';
    
    // Build query based on filters
    $where_clause = "WHERE 1=1";
    $params = [];
    
    if ($start_date) {
        $where_clause .= " AND date >= ?";
        $params[] = $start_date;
    }
    
    if ($end_date) {
        $where_clause .= " AND date <= ?";
        $params[] = $end_date;
    }
    
    if ($user_filter !== 'all') {
        $where_clause .= " AND user_id = ?";
        $params[] = $user_filter;
    }
    
    // For this demo, we'll just generate some sample data
    // In a real system, you would have actual time records in a table
    $stmt = $pdo->prepare("SELECT u.username, u.first_name, u.last_name, u.user_type 
                          FROM users u $where_clause 
                          ORDER BY u.user_type, u.first_name");
    $stmt->execute($params);
    $report_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - DTR System</title>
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
                        <a class="nav-link active" href="admin_reports.php"><i class="fas fa-chart-bar me-2"></i>Reports</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin_time_records.php"><i class="fas fa-clock me-2"></i>Time Records</a>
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
                            <h2 class="mb-0">Reports</h2>
                            <p class="text-muted">Generate and view system reports</p>
                        </div>
                    </div>
                    
                    <!-- Report Filters -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Report Filters</h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="">
                                        <div class="row">
                                            <div class="col-md-3 mb-3">
                                                <label for="start_date" class="form-label">Start Date</label>
                                                <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo isset($_POST['start_date']) ? htmlspecialchars($_POST['start_date']) : ''; ?>">
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label for="end_date" class="form-label">End Date</label>
                                                <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo isset($_POST['end_date']) ? htmlspecialchars($_POST['end_date']) : ''; ?>">
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label for="user_filter" class="form-label">User Filter</label>
                                                <select class="form-control" id="user_filter" name="user_filter">
                                                    <option value="all" <?php echo (!isset($_POST['user_filter']) || $_POST['user_filter'] == 'all') ? 'selected' : ''; ?>>All Users</option>
                                                    <?php foreach ($users as $usr): ?>
                                                        <option value="<?php echo $usr['id']; ?>" <?php echo (isset($_POST['user_filter']) && $_POST['user_filter'] == $usr['id']) ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($usr['first_name'] . ' ' . $usr['last_name'] . ' (' . $usr['user_type'] . ')'); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-3 mb-3 d-flex align-items-end">
                                                <button type="submit" name="generate_report" class="btn btn-primary w-100">
                                                    <i class="fas fa-chart-bar me-2"></i>Generate Report
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Report Results -->
                    <?php if (!empty($report_data)): ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="fas fa-table me-2"></i>Report Results</h5>
                                    <div>
                                        <button class="btn btn-success btn-sm">
                                            <i class="fas fa-file-excel me-1"></i> Export Excel
                                        </button>
                                        <button class="btn btn-danger btn-sm ms-2">
                                            <i class="fas fa-file-pdf me-1"></i> Export PDF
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
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($report_data as $row): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($row['id'] ?? 'N/A'); ?></td>
                                                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                                    <td><span class="badge bg-<?php echo $row['user_type'] === 'admin' ? 'danger' : 'primary'; ?>"><?php echo ucfirst(htmlspecialchars($row['user_type'])); ?></span></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php elseif (isset($_POST['generate_report'])): ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-info" role="alert">
                                <i class="fas fa-info-circle me-2"></i> No data found for the selected filters.
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Report Summary -->
                    <?php if (!empty($report_data)): ?>
                    <div class="row mt-4">
                        <div class="col-md-4 mb-3">
                            <div class="card bg-primary text-white text-center">
                                <div class="card-body">
                                    <h3><?php echo count($report_data); ?></h3>
                                    <p class="mb-0">Total Records</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card bg-success text-white text-center">
                                <div class="card-body">
                                    <h3><?php echo count(array_filter($report_data, function($r) { return $r['user_type'] === 'admin'; })); ?></h3>
                                    <p class="mb-0">Admins</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card bg-info text-white text-center">
                                <div class="card-body">
                                    <h3><?php echo count(array_filter($report_data, function($r) { return $r['user_type'] === 'faculty'; })); ?></h3>
                                    <p class="mb-0">Faculty</p>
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