<!-- dashboard/admin/users.php - User Management -->
<?php
session_start();
require_once '../../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: ../../auth/login.php');
    exit;
}

// Handle user actions
if ($_POST) {
    if ($_POST['action'] === 'toggle_status' && isset($_POST['user_id'])) {
        $user_id = intval($_POST['user_id']);
        $stmt = $pdo->prepare("UPDATE users SET is_active = NOT is_active WHERE id = ? AND user_type != 'admin'");
        $stmt->execute([$user_id]);
        $message = "User status updated successfully!";
    }
}

// Get all users with pagination
$page = $_GET['page'] ?? 1;
$limit = 20;
$offset = ($page - 1) * $limit;

$usersStmt = $pdo->prepare("
    SELECT u.*, 
           wp.skills, wp.rating, wp.total_jobs_completed,
           cp.company_name
    FROM users u
    LEFT JOIN worker_profiles wp ON u.id = wp.user_id
    LEFT JOIN client_profiles cp ON u.id = cp.user_id
    WHERE u.user_type != 'admin'
    ORDER BY u.created_at DESC
    LIMIT ? OFFSET ?
");
$usersStmt->execute([$limit, $offset]);
$users = $usersStmt->fetchAll();

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE user_type != 'admin'");
$countStmt->execute();
$total_users = $countStmt->fetchColumn();
$total_pages = ceil($total_users / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - OnCall Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        /* Include the same admin styling as dashboard */
        /* ... (same CSS as admin dashboard) ... */
        
        .users-table {
            width: 100%;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        .users-table th,
        .users-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }
        
        .users-table th {
            background: var(--surface);
            font-weight: 600;
            color: var(--text-primary);
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: var(--primary-dark);
        }
        
        .toggle-btn {
            background: var(--success);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.8rem;
        }
        
        .toggle-btn.inactive {
            background: var(--error);
        }
        
        .search-filters {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        .search-filters .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Same sidebar as admin dashboard -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3>OnCall</h3>
                <p>Admin Control Panel</p>
                <div class="admin-badge">ADMINISTRATOR</div>
            </div>
            <ul class="sidebar-menu">
                <li><a href="index.php"><span class="menu-icon">🏠</span> Dashboard</a></li>
                <li><a href="users.php" class="active"><span class="menu-icon">👥</span> User Management</a></li>
                <li><a href="jobs.php"><span class="menu-icon">💼</span> Job Management</a></li>
                <li><a href="categories.php"><span class="menu-icon">📂</span> Categories</a></li>
                <li><a href="payments.php"><span class="menu-icon">💳</span> Payments</a></li>
                <li><a href="reviews.php"><span class="menu-icon">⭐</span> Reviews</a></li>
                <li><a href="reports.php"><span class="menu-icon">📊</span> Reports</a></li>
                <li><a href="settings.php"><span class="menu-icon">⚙️</span> System Settings</a></li>
                <li><a href="../../auth/logout.php"><span class="menu-icon">🚪</span> Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <div class="dashboard-header">
                <h1>User Management</h1>
                <p>Manage all platform users • Total: <?php echo number_format($total_users); ?> users</p>
            </div>

            <?php if (isset($message)): ?>
                <div class="alert-box" style="background: #d1fae5; border-color: #a7f3d0; color: #065f46;">
                    <h4 style="color: #065f46;">✅ Success</h4>
                    <p><?php echo htmlspecialchars($message); ?></p>
                </div>
            <?php endif; ?>

            <!-- Search and Filters -->
            <div class="search-filters">
                <h3>Search & Filter Users</h3>
                <form method="GET">
                    <div class="form-row">
                        <div>
                            <input type="text" name="search" placeholder="Search by name, email, username..." 
                                   value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                        </div>
                        <div>
                            <select name="user_type">
                                <option value="">All User Types</option>
                                <option value="blue_collar" <?php echo ($_GET['user_type'] ?? '') === 'blue_collar' ? 'selected' : ''; ?>>Blue Collar</option>
                                <option value="white_collar" <?php echo ($_GET['user_type'] ?? '') === 'white_collar' ? 'selected' : ''; ?>>White Collar</option>
                                <option value="client" <?php echo ($_GET['user_type'] ?? '') === 'client' ? 'selected' : ''; ?>>Client</option>
                            </select>
                        </div>
                        <div>
                            <select name="status">
                                <option value="">All Status</option>
                                <option value="active" <?php echo ($_GET['status'] ?? '') === 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo ($_GET['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="btn-primary">Search</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Users Table -->
            <div class="admin-section">
                <div class="section-header">
                    <h2><span class="section-icon">👥</span>Platform Users</h2>
                    <span><?php echo count($users); ?> users on this page</span>
                </div>
                <div class="section-content" style="padding: 0;">
                    <table class="users-table">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Contact</th>
                                <th>Type</th>
                                <th>Joined</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center;">
                                            <div class="user-avatar">
                                                <?php echo strtoupper(substr($user['first_name'] ?? $user['username'], 0, 1)); ?>
                                            </div>
                                            <div style="margin-left: 1rem;">
                                                <strong><?php echo htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '') ?: $user['username']); ?></strong>
                                                <?php if ($user['company_name']): ?>
                                                    <br><small><?php echo htmlspecialchars($user['company_name']); ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($user['email']): ?>
                                            📧 <?php echo htmlspecialchars($user['email']); ?><br>
                                        <?php endif; ?>
                                        <?php if ($user['phone']): ?>
                                            📱 <?php echo htmlspecialchars($user['phone']); ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="user-type-badge badge-<?php echo str_replace('_', '-', $user['user_type']); ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $user['user_type'])); ?>
                                        </span>
                                        <?php if ($user['rating']): ?>
                                            <br><small>⭐ <?php echo number_format($user['rating'], 1); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $user['is_active'] ? 'active' : 'inactive'; ?>">
                                            <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="action" value="toggle_status">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" 
                                                    class="toggle-btn <?php echo $user['is_active'] ? '' : 'inactive'; ?>"
                                                    data-confirm="Are you sure you want to <?php echo $user['is_active'] ? 'deactivate' : 'activate'; ?> this user?">
                                                <?php echo $user['is_active'] ? 'Deactivate' : 'Activate'; ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div style="text-align: center; margin: 2rem 0;">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?php echo $i; ?>" 
                           style="padding: 0.5rem 1rem; margin: 0 0.25rem; background: <?php echo ($i == $page) ? 'var(--admin-red)' : 'white'; ?>; color: <?php echo ($i == $page) ? 'white' : 'var(--text-primary)'; ?>; text-decoration: none; border-radius: 4px; border: 1px solid var(--border);">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <script>
        // Add confirmation dialogs
        document.querySelectorAll('[data-confirm]').forEach(element => {
            element.addEventListener('click', function(e) {
                const message = this.getAttribute('data-confirm');
                if (!confirm(message)) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>