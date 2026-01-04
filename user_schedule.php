<?php
require_once 'includes/db_connect.php';
require_once 'includes/session.php';

requireLogin();
if (isAdmin()) {
    header("Location: admin_home.php");
    exit();
}

$user = getCurrentUser();

// For this demo, we'll create sample schedule data for the current user
$sample_schedule = [
    ['id' => 1, 'day' => 'Monday', 'date' => '2026-01-05', 'time_in' => '08:00 AM', 'time_out' => '05:00 PM', 'status' => 'Scheduled'],
    ['id' => 2, 'day' => 'Tuesday', 'date' => '2026-01-06', 'time_in' => '08:00 AM', 'time_out' => '05:00 PM', 'status' => 'Scheduled'],
    ['id' => 3, 'day' => 'Wednesday', 'date' => '2026-01-07', 'time_in' => '08:00 AM', 'time_out' => '05:00 PM', 'status' => 'Scheduled'],
    ['id' => 4, 'day' => 'Thursday', 'date' => '2026-01-08', 'time_in' => '08:00 AM', 'time_out' => '05:00 PM', 'status' => 'Scheduled'],
    ['id' => 5, 'day' => 'Friday', 'date' => '2026-01-09', 'time_in' => '08:00 AM', 'time_out' => '05:00 PM', 'status' => 'Scheduled'],
    ['id' => 6, 'day' => 'Saturday', 'date' => '2026-01-10', 'time_in' => '09:00 AM', 'time_out' => '04:00 PM', 'status' => 'Optional'],
    ['id' => 7, 'day' => 'Sunday', 'date' => '2026-01-11', 'time_in' => '-', 'time_out' => '-', 'status' => 'Off'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule - DTR System</title>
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
                        <a class="nav-link" href="user_reports.php"><i class="fas fa-chart-line me-2"></i>My Reports</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="user_schedule.php"><i class="fas fa-calendar-alt me-2"></i>My Schedule</a>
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
                            <h2 class="mb-0">My Schedule</h2>
                            <p class="text-muted">View your work schedule and time allocations</p>
                        </div>
                    </div>
                    
                    <!-- Schedule Filters -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Schedule Filters</h5>
                                </div>
                                <div class="card-body">
                                    <form>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="month_filter" class="form-label">Month</label>
                                                <select class="form-control" id="month_filter" name="month_filter">
                                                    <option value="January">January</option>
                                                    <option value="February">February</option>
                                                    <option value="March">March</option>
                                                    <option value="April">April</option>
                                                    <option value="May">May</option>
                                                    <option value="June">June</option>
                                                    <option value="July">July</option>
                                                    <option value="August">August</option>
                                                    <option value="September">September</option>
                                                    <option value="October">October</option>
                                                    <option value="November">November</option>
                                                    <option value="December">December</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="year_filter" class="form-label">Year</label>
                                                <select class="form-control" id="year_filter" name="year_filter">
                                                    <option value="2026">2026</option>
                                                    <option value="2025">2025</option>
                                                    <option value="2024">2024</option>
                                                    <option value="2023">2023</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3 d-flex align-items-end">
                                                <button type="submit" class="btn btn-primary w-100">
                                                    <i class="fas fa-search me-2"></i>Filter Schedule
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Schedule Table -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="fas fa-calendar me-2"></i>Work Schedule</h5>
                                    <div>
                                        <button class="btn btn-success btn-sm">
                                            <i class="fas fa-file-excel me-1"></i> Export Excel
                                        </button>
                                        <button class="btn btn-info btn-sm ms-2">
                                            <i class="fas fa-print me-1"></i> Print Schedule
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Day</th>
                                                    <th>Date</th>
                                                    <th>Time In</th>
                                                    <th>Time Out</th>
                                                    <th>Hours</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($sample_schedule as $schedule): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($schedule['day']); ?></td>
                                                    <td><?php echo htmlspecialchars($schedule['date']); ?></td>
                                                    <td><?php echo htmlspecialchars($schedule['time_in']); ?></td>
                                                    <td><?php echo htmlspecialchars($schedule['time_out']); ?></td>
                                                    <td>
                                                        <?php 
                                                        if ($schedule['time_in'] !== '-' && $schedule['time_out'] !== '-') {
                                                            echo '9.0';
                                                        } else {
                                                            echo '-';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <span class="badge 
                                                            <?php 
                                                                if ($schedule['status'] === 'Scheduled') echo 'bg-primary';
                                                                elseif ($schedule['status'] === 'Optional') echo 'bg-warning';
                                                                else echo 'bg-secondary';
                                                            ?>">
                                                            <?php echo htmlspecialchars($schedule['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-info" title="View Details">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Schedule Summary -->
                    <div class="row mt-4">
                        <div class="col-md-3 mb-3">
                            <div class="card bg-primary text-white text-center">
                                <div class="card-body">
                                    <h3>5</h3>
                                    <p class="mb-0">Work Days</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-success text-white text-center">
                                <div class="card-body">
                                    <h3>2</h3>
                                    <p class="mb-0">Off Days</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-info text-white text-center">
                                <div class="card-body">
                                    <h3>45.0</h3>
                                    <p class="mb-0">Weekly Hours</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card bg-warning text-white text-center">
                                <div class="card-body">
                                    <h3>1</h3>
                                    <p class="mb-0">Optional Day</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Schedule Notes -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Schedule Notes</h5>
                                </div>
                                <div class="card-body">
                                    <p class="text-muted">Your work schedule for the current period. Please follow the schedule as assigned.</p>
                                    <p class="mb-0">For schedule changes or requests, please contact your supervisor.</p>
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