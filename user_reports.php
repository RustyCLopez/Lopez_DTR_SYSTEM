<?php
require_once 'includes/db_connect.php';
require_once 'includes/session.php';

requireLogin();
if (isAdmin()) {
    header("Location: admin_home.php");
    exit();
}

$user = getCurrentUser();

// For this demo, we'll create sample report data for the current user
$sample_records = [
    ['id' => 1, 'date' => '2026-01-03', 'time_in' => '08:00 AM', 'time_out' => '05:00 PM', 'status' => 'Completed', 'hours' => '9.0'],
    ['id' => 2, 'date' => '2026-01-02', 'time_in' => '08:15 AM', 'time_out' => '04:45 PM', 'status' => 'Completed', 'hours' => '8.5'],
    ['id' => 3, 'date' => '2026-01-01', 'time_in' => '07:45 AM', 'time_out' => '05:15 PM', 'status' => 'Completed', 'hours' => '9.5'],
    ['id' => 4, 'date' => '2025-12-31', 'time_in' => '08:30 AM', 'time_out' => '05:00 PM', 'status' => 'Completed', 'hours' => '8.5'],
    ['id' => 5, 'date' => '2025-12-30', 'time_in' => '08:00 AM', 'time_out' => '04:30 PM', 'status' => 'Completed', 'hours' => '8.0'],
];

// Apply date filter if form submitted
$filtered_records = $sample_records;
if (isset($_POST['generate_report'])) {
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    
    $filtered_records = array_filter($sample_records, function($record) use ($start_date, $end_date) {
        $record_date = $record['date'];
        $match = true;
        
        if ($start_date && $record_date < $start_date) {
            $match = false;
        }
        
        if ($end_date && $record_date > $end_date) {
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
    <title>My Reports - DTR System</title>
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
                        <a class="nav-link" href="user_home.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_home.php"><i class="fas fa-clock me-2"></i>Time In/Out</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_records.php"><i class="fas fa-history me-2"></i>My Records</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="user_reports.php"><i class="fas fa-chart-line me-2"></i>My Reports</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="user_schedule.php"><i class="fas fa-calendar-alt me-2"></i>My Schedule</a>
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
                            <h2 class="mb-0">My Reports</h2>
                            <p class="text-muted">Generate and view your personal reports</p>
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
                                            <div class="col-md-4 mb-3">
                                                <label for="start_date" class="form-label">Start Date</label>
                                                <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo isset($_POST['start_date']) ? htmlspecialchars($_POST['start_date']) : ''; ?>">
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="end_date" class="form-label">End Date</label>
                                                <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo isset($_POST['end_date']) ? htmlspecialchars($_POST['end_date']) : ''; ?>">
                                            </div>
                                            <div class="col-md-4 mb-3 d-flex align-items-end">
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
                                                    <th>Date</th>
                                                    <th>Time In</th>
                                                    <th>Time Out</th>
                                                    <th>Hours</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($filtered_records as $record): ?>
                                                <tr>
                                                    <td><?php echo $record['id']; ?></td>
                                                    <td><?php echo htmlspecialchars($record['date']); ?></td>
                                                    <td><?php echo htmlspecialchars($record['time_in']); ?></td>
                                                    <td><?php echo htmlspecialchars($record['time_out']); ?></td>
                                                    <td><?php echo htmlspecialchars($record['hours']); ?></td>
                                                    <td><span class="badge bg-success"><?php echo htmlspecialchars($record['status']); ?></span></td>
                                                </tr>
                                                <?php endforeach; ?>
                                                
                                                <?php if (empty($filtered_records)): ?>
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">No data found for the selected date range.</td>
                                                </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Report Summary -->
                    <?php if (!empty($filtered_records)): ?>
                    <div class="row mt-4">
                        <div class="col-md-3 mb-3">
                            <div class="card bg-primary text-white text-center">
                                <div class="card-body">
                                    <h3><?php echo count($filtered_records); ?></h3>
                                    <p class="mb-0">Total Days</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-success text-white text-center">
                                <div class="card-body">
                                    <h3>
                                        <?php 
                                        $total_hours = array_sum(array_map(function($r) { return floatval($r['hours']); }, $filtered_records));
                                        echo number_format($total_hours, 1);
                                        ?>
                                    </h3>
                                    <p class="mb-0">Total Hours</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-info text-white text-center">
                                <div class="card-body">
                                    <h3>
                                        <?php 
                                        $avg_hours = count($filtered_records) > 0 ? $total_hours / count($filtered_records) : 0;
                                        echo number_format($avg_hours, 1);
                                        ?>
                                    </h3>
                                    <p class="mb-0">Avg. Hours/Day</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white text-center">
                                <div class="card-body">
                                    <h3>0</h3>
                                    <p class="mb-0">Overtime Hours</p>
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