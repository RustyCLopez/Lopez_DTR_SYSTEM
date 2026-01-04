<?php
require_once 'includes/db_connect.php';
require_once 'includes/session.php';

requireLogin();
requireAdmin();

$user = getCurrentUser();

// Handle user deletion
if (isset($_POST['delete_user']) && isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];
    $stmt = $pdo->prepare("UPDATE users SET is_active = 0 WHERE id = ?");
    $stmt->execute([$user_id]);
}

// Handle adding new user
if (isset($_POST['add_user'])) {
    $username = trim($_POST['new_username']);
    $email = trim($_POST['new_email']);
    $first_name = trim($_POST['new_first_name']);
    $last_name = trim($_POST['new_last_name']);
    $password = $_POST['new_password'];
    $user_type = $_POST['new_user_type'];
    
    // Validation
    if (empty($username) || empty($email) || empty($first_name) || empty($last_name) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } else {
        // Check if username or email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->rowCount() > 0) {
            $error = 'Username or email already exists.';
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, first_name, last_name, user_type) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$username, $email, $hashed_password, $first_name, $last_name, $user_type])) {
                $success = 'User added successfully!';
            } else {
                $error = 'Failed to add user. Please try again.';
            }
        }
    }
}

// Get users with search and sort
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
$order = isset($_GET['order']) && $_GET['order'] === 'desc' ? 'DESC' : 'ASC';

$where_clause = "WHERE is_active = 1";
$params = [];

if (!empty($search)) {
    $where_clause .= " AND (username LIKE ? OR email LIKE ? OR first_name LIKE ? OR last_name LIKE ?)";
    $search_param = "%$search%";
    $params = [$search_param, $search_param, $search_param, $search_param];
}

$stmt = $pdo->prepare("SELECT id, username, email, first_name, last_name, user_type, created_at FROM users $where_clause ORDER BY $sort $order");
$stmt->execute($params);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$user = getCurrentUser();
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
                        <a class="nav-link active" href="admin_dashboard.php"><i class="fas fa-users me-2"></i>Manage Users</a>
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
                            <p class="text-muted">Manage users and system settings</p>
                        </div>
                    </div>
                    
                    <!-- Add User Form -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card admin-card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Add New User</h5>
                                </div>
                                <div class="card-body">
                                    <?php if (isset($error)): ?>
                                        <div class="alert alert-danger" role="alert">
                                            <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if (isset($success)): ?>
                                        <div class="alert alert-success" role="alert">
                                            <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <form method="POST" action="">
                                        <div class="row">
                                            <div class="col-md-3 mb-3">
                                                <label for="new_first_name" class="form-label">First Name</label>
                                                <input type="text" class="form-control" id="new_first_name" name="new_first_name" required>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <label for="new_last_name" class="form-label">Last Name</label>
                                                <input type="text" class="form-control" id="new_last_name" name="new_last_name" required>
                                            </div>
                                            <div class="col-md-2 mb-3">
                                                <label for="new_username" class="form-label">Username</label>
                                                <input type="text" class="form-control" id="new_username" name="new_username" required>
                                            </div>
                                            <div class="col-md-2 mb-3">
                                                <label for="new_email" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="new_email" name="new_email" required>
                                            </div>
                                            <div class="col-md-2 mb-3">
                                                <label for="new_user_type" class="form-label">User Type</label>
                                                <select class="form-control" id="new_user_type" name="new_user_type" required>
                                                    <option value="faculty">Faculty</option>
                                                    <option value="admin">Admin</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3 mb-3">
                                                <label for="new_password" class="form-label">Password</label>
                                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                                            </div>
                                            <div class="col-md-9 mb-3 d-flex align-items-end">
                                                <button type="submit" name="add_user" class="btn btn-primary">
                                                    <i class="fas fa-plus me-2"></i>Add User
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- User List -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card admin-card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h5 class="mb-0"><i class="fas fa-users me-2"></i>Users List</h5>
                                    <div class="d-flex">
                                        <form class="d-flex" method="GET" action="">
                                            <input class="form-control me-2 search-box" type="search" name="search" placeholder="Search users..." value="<?php echo htmlspecialchars($search); ?>">
                                            <button class="btn btn-outline-primary" type="submit">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <a href="?sort=id&order=<?php echo $sort === 'id' && $order === 'ASC' ? 'desc' : 'asc'; ?>&search=<?php echo urlencode($search); ?>" 
                                                           class="sort-link <?php echo $sort === 'id' ? 'active' : ''; ?>">
                                                            ID <i class="fas <?php echo $sort === 'id' && $order === 'ASC' ? 'fa-arrow-up' : 'fa-arrow-down'; ?>"></i>
                                                        </a>
                                                    </th>
                                                    <th>
                                                        <a href="?sort=first_name&order=<?php echo $sort === 'first_name' && $order === 'ASC' ? 'desc' : 'asc'; ?>&search=<?php echo urlencode($search); ?>" 
                                                           class="sort-link <?php echo $sort === 'first_name' ? 'active' : ''; ?>">
                                                            Name <i class="fas <?php echo $sort === 'first_name' && $order === 'ASC' ? 'fa-arrow-up' : 'fa-arrow-down'; ?>"></i>
                                                        </a>
                                                    </th>
                                                    <th>
                                                        <a href="?sort=username&order=<?php echo $sort === 'username' && $order === 'ASC' ? 'desc' : 'asc'; ?>&search=<?php echo urlencode($search); ?>" 
                                                           class="sort-link <?php echo $sort === 'username' ? 'active' : ''; ?>">
                                                            Username <i class="fas <?php echo $sort === 'username' && $order === 'ASC' ? 'fa-arrow-up' : 'fa-arrow-down'; ?>"></i>
                                                        </a>
                                                    </th>
                                                    <th>
                                                        <a href="?sort=email&order=<?php echo $sort === 'email' && $order === 'ASC' ? 'desc' : 'asc'; ?>&search=<?php echo urlencode($search); ?>" 
                                                           class="sort-link <?php echo $sort === 'email' ? 'active' : ''; ?>">
                                                            Email <i class="fas <?php echo $sort === 'email' && $order === 'ASC' ? 'fa-arrow-up' : 'fa-arrow-down'; ?>"></i>
                                                        </a>
                                                    </th>
                                                    <th>
                                                        <a href="?sort=user_type&order=<?php echo $sort === 'user_type' && $order === 'ASC' ? 'desc' : 'asc'; ?>&search=<?php echo urlencode($search); ?>" 
                                                           class="sort-link <?php echo $sort === 'user_type' ? 'active' : ''; ?>">
                                                            Type <i class="fas <?php echo $sort === 'user_type' && $order === 'ASC' ? 'fa-arrow-up' : 'fa-arrow-down'; ?>"></i>
                                                        </a>
                                                    </th>
                                                    <th>Created</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($users as $user_row): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($user_row['id']); ?></td>
                                                    <td><?php echo htmlspecialchars($user_row['first_name'] . ' ' . $user_row['last_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($user_row['username']); ?></td>
                                                    <td><?php echo htmlspecialchars($user_row['email']); ?></td>
                                                    <td><span class="badge bg-<?php echo $user_row['user_type'] === 'admin' ? 'danger' : 'primary'; ?>"><?php echo ucfirst(htmlspecialchars($user_row['user_type'])); ?></span></td>
                                                    <td><?php echo date('M j, Y', strtotime($user_row['created_at'])); ?></td>
                                                    <td>
                                                        <form method="POST" style="display:inline;" onsubmit="return confirmDelete();">
                                                            <input type="hidden" name="user_id" value="<?php echo $user_row['id']; ?>">
                                                            <button type="submit" name="delete_user" class="btn btn-sm btn-danger">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                                
                                                <?php if (empty($users)): ?>
                                                <tr>
                                                    <td colspan="7" class="text-center">No users found.</td>
                                                </tr>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    
                                    <?php if (!empty($search) && empty($users)): ?>
                                    <div class="text-center py-4">
                                        <i class="fas fa-search fa-2x text-muted mb-2"></i>
                                        <p class="text-muted">No users match your search for "<?php echo htmlspecialchars($search); ?>"</p>
                                        <a href="admin_dashboard.php" class="btn btn-outline-primary">Clear Search</a>
                                    </div>
                                    <?php endif; ?>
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