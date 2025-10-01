<?php
session_start();
include(__DIR__ . '/../../config/database.php');

// ✅ Only logged-in employer
$employer_user_id = $_SESSION['user_id'] ?? null;
if (!$employer_user_id || $_SESSION['role'] !== 'employer') {
    header("Location: ../../auth/login.php");
    exit;
}

// ✅ Get employer's company
$stmt = $pdo->prepare("SELECT * FROM companies WHERE user_id = ?");
$stmt->execute([$employer_user_id]);
$company = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$company) die("⚠ Company not found.");
$company_id = $company['id'];

// ✅ Get employer username
$stmt = $pdo->prepare("SELECT username FROM users WHERE user_id = ?");
$stmt->execute([$employer_user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// ✅ Handle application Accept/Reject
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['application_id'], $_POST['action'])) {
    $app_id = $_POST['application_id'];
    $action = $_POST['action'];
    if (in_array($action, ['accepted', 'rejected'])) {
        $update = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
        $update->execute([$action, $app_id]);
        header("Location: " . $_SERVER['PHP_SELF'] . "?page=" . ($_GET['page'] ?? 'dashboard'));
        exit;
    }
}

// ✅ Fetch posted jobs
$stmt = $pdo->prepare("SELECT * FROM jobs WHERE company_id = ? ORDER BY created_at DESC");
$stmt->execute([$company_id]);
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ✅ Fetch applications with worker details and search filtering
$search_name = $_GET['applicant_name'] ?? '';
$search_job = $_GET['job_title'] ?? '';

$sql = "
SELECT a.id AS application_id, a.status, a.applied_at,
       j.title AS job_title,
       w.email, w.phone, w.location, w.skills, w.experience_level,
       u.username
FROM applications a
JOIN jobs j ON a.job_id = j.job_id
JOIN white_collar_workers w ON a.worker_id = w.user_id
JOIN users u ON w.user_id = u.user_id
WHERE j.company_id = ?
";

$params = [$company_id];
if (!empty($search_name)) {
    $sql .= " AND u.username LIKE ?";
    $params[] = '%' . $search_name . '%';
}
if (!empty($search_job)) {
    $sql .= " AND j.title LIKE ?";
    $params[] = '%' . $search_job . '%';
}
$sql .= " ORDER BY a.applied_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count applications by status
$pending_count = count(array_filter($applications, fn($a) => $a['status'] === 'pending'));
$accepted_count = count(array_filter($applications, fn($a) => $a['status'] === 'accepted'));
$rejected_count = count(array_filter($applications, fn($a) => $a['status'] === 'rejected'));

$current_page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html>

<head>
    <title>OnCall - Employer Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }

        /* Navigation Bar */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            padding: 0 40px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: bold;
            color: #ff9500;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: #ff9500;
            color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 5px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #64748b;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: #fff7ed;
            color: #ff9500;
        }

        .user-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-icon {
            position: relative;
            width: 40px;
            height: 40px;
            background: #f1f5f9;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.3s;
        }

        .notification-icon:hover {
            background: #e2e8f0;
        }

        .notification-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            background: #ef4444;
            color: white;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            padding: 5px;
            border-radius: 25px;
            transition: background 0.3s;
        }

        .user-profile:hover {
            background: #f1f5f9;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: #ff9500;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-weight: 600;
            color: #1e293b;
            font-size: 14px;
        }

        .user-role {
            font-size: 12px;
            color: #64748b;
        }

        .logout-btn {
            background: #fff7ed;
            color: #ff9500;
            border: 2px solid #ff9500;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .logout-btn:hover {
            background: #ff9500;
            color: white;
        }

        /* Search Bar Section */
        .search-section {
            background: white;
            padding: 30px 40px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .search-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .search-title {
            font-size: 24px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 20px;
        }

        .search-form {
            display: flex;
            gap: 15px;
            align-items: end;
        }

        .form-group {
            flex: 1;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: #475569;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #ff9500;
        }

        .search-btn {
            padding: 12px 40px;
            background: #ff9500;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            white-space: nowrap;
        }

        .search-btn:hover {
            background: #e68600;
        }

        /* Main Content */
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 40px;
        }

        .page-content {
            display: none;
        }

        .page-content.active {
            display: block;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #ff9500;
        }

        .stat-label {
            color: #64748b;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .stat-value {
            color: #1e293b;
            font-size: 32px;
            font-weight: bold;
        }

        .section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        h2 {
            color: #ff9500;
            font-size: 20px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f5f9;
        }

        .company-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .company-item {
            padding: 15px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .company-item label {
            display: block;
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .company-item p {
            color: #1e293b;
            font-size: 15px;
            font-weight: 500;
        }

        .job-card {
            border: 2px solid #e2e8f0;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 12px;
            background: #fafafa;
            transition: all 0.3s;
        }

        .job-card:hover {
            border-color: #ff9500;
            box-shadow: 0 4px 12px rgba(255, 149, 0, 0.1);
        }

        .job-card h4 {
            color: #1e293b;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .job-meta {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .application-card {
            border: 2px solid #e2e8f0;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 12px;
            background: white;
        }

        .application-card h4 {
            color: #1e293b;
            margin-bottom: 15px;
            font-size: 18px;
        }

        .applicant-info {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .applicant-info p {
            margin: 8px 0;
            color: #475569;
            font-size: 14px;
        }

        .applicant-info strong {
            color: #1e293b;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .status-pending {
            background: #fef3c7;
            color: #f59e0b;
        }

        .status-accepted {
            background: #d1fae5;
            color: #10b981;
        }

        .status-rejected {
            background: #fee2e2;
            color: #ef4444;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-accept {
            background: #10b981;
            color: white;
        }

        .btn-accept:hover {
            background: #059669;
        }

        .btn-reject {
            background: #ef4444;
            color: white;
        }

        .btn-reject:hover {
            background: #dc2626;
        }

        .btn[disabled] {
            background: #e2e8f0;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }
    </style>
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <div class="logo-icon">OC</div>
                OnCall
            </div>

            <ul class="nav-links">
                <li><a href="?page=dashboard" class="<?= $current_page === 'dashboard' ? 'active' : '' ?>">Dashboard</a></li>
                <li><a href="?page=posted_jobs" class="<?= $current_page === 'posted_jobs' ? 'active' : '' ?>">Posted Jobs</a></li>
                <li><a href="?page=applications" class="<?= $current_page === 'applications' ? 'active' : '' ?>">Applications</a></li>
                <li><a href="?page=company_profile" class="<?= $current_page === 'company_profile' ? 'active' : '' ?>">Company Profile</a></li>
            </ul>

            <div class="user-section">
                <div class="notification-icon">
                    <span>🔔</span>
                    <div class="notification-badge"><?= $pending_count ?></div>
                </div>
                <div class="user-profile">
                    <div class="user-avatar">
                        <?= strtoupper(substr($user['username'] ?? 'E', 0, 2)) ?>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?= htmlspecialchars($user['username'] ?? 'Employer') ?></div>
                        <div class="user-role">Employer</div>
                    </div>
                </div>
                <a href="../../auth/logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Search Bar Section -->
    <div class="search-section">
        <div class="search-container">
            <h1 class="search-title">Search Applications</h1>
            <form class="search-form" method="GET" action="">
                <input type="hidden" name="page" value="<?= htmlspecialchars($current_page) ?>">
                <div class="form-group">
                    <label for="applicant_name">Applicant Name</label>
                    <input type="text" id="applicant_name" name="applicant_name" placeholder="Search by name" value="<?= htmlspecialchars($search_name) ?>">
                </div>
                <div class="form-group">
                    <label for="job_title">Job Title</label>
                    <input type="text" id="job_title" name="job_title" placeholder="Search by job title" value="<?= htmlspecialchars($search_job) ?>">
                </div>
                <button type="submit" class="search-btn">Search</button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Dashboard Page -->
        <div class="page-content <?= $current_page === 'dashboard' ? 'active' : '' ?>">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Jobs Posted</div>
                    <div class="stat-value"><?= count($jobs) ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Pending Applications</div>
                    <div class="stat-value"><?= $pending_count ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Accepted</div>
                    <div class="stat-value"><?= $accepted_count ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Rejected</div>
                    <div class="stat-value"><?= $rejected_count ?></div>
                </div>
            </div>

            <div class="section">
                <h2>Recent Applications</h2>
                <?php if (!empty($applications)): ?>
                    <?php foreach (array_slice($applications, 0, 5) as $app): ?>
                        <div class="application-card">
                            <h4><?= htmlspecialchars($app['username']) ?> - <?= htmlspecialchars($app['job_title']) ?></h4>
                            <span class="status-badge status-<?= $app['status'] ?>">
                                <?= ucfirst($app['status']) ?>
                            </span>
                            <div class="applicant-info">
                                <p><strong>Email:</strong> <?= htmlspecialchars($app['email']) ?></p>
                                <p><strong>Phone:</strong> <?= htmlspecialchars($app['phone']) ?></p>
                                <p><strong>Location:</strong> <?= htmlspecialchars($app['location']) ?></p>
                                <p><strong>Skills:</strong> <?= htmlspecialchars($app['skills']) ?></p>
                                <p><strong>Experience:</strong> <?= htmlspecialchars($app['experience_level']) ?></p>
                                <p><strong>Applied:</strong> <?= $app['applied_at'] ?></p>
                            </div>
                            <?php if ($app['status'] === 'pending'): ?>
                                <div class="action-buttons">
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="application_id" value="<?= $app['application_id'] ?>">
                                        <button type="submit" name="action" value="accepted" class="btn btn-accept">✅ Accept</button>
                                    </form>
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="application_id" value="<?= $app['application_id'] ?>">
                                        <button type="submit" name="action" value="rejected" class="btn btn-reject">❌ Reject</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-data">No applications yet.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Posted Jobs Page -->
        <div class="page-content <?= $current_page === 'posted_jobs' ? 'active' : '' ?>">
            <div class="section">
                <h2>Your Posted Jobs (<?= count($jobs) ?>)</h2>
                <?php if (!empty($jobs)): ?>
                    <?php foreach ($jobs as $job): ?>
                        <div class="job-card">
                            <h4><?= htmlspecialchars($job['title']) ?></h4>
                            <p class="job-meta">📍 <?= htmlspecialchars($job['location']) ?> • Posted: <?= date('M d, Y', strtotime($job['created_at'])) ?></p>
                            <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-data">No jobs posted yet.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Applications Page -->
        <div class="page-content <?= $current_page === 'applications' ? 'active' : '' ?>">
            <div class="section">
                <h2>All Applications (<?= count($applications) ?>)</h2>
                <?php if (!empty($applications)): ?>
                    <?php foreach ($applications as $app): ?>
                        <div class="application-card">
                            <h4><?= htmlspecialchars($app['username']) ?> - <?= htmlspecialchars($app['job_title']) ?></h4>
                            <span class="status-badge status-<?= $app['status'] ?>">
                                <?= ucfirst($app['status']) ?>
                            </span>
                            <div class="applicant-info">
                                <p><strong>Email:</strong> <?= htmlspecialchars($app['email']) ?></p>
                                <p><strong>Phone:</strong> <?= htmlspecialchars($app['phone']) ?></p>
                                <p><strong>Location:</strong> <?= htmlspecialchars($app['location']) ?></p>
                                <p><strong>Skills:</strong> <?= htmlspecialchars($app['skills']) ?></p>
                                <p><strong>Experience:</strong> <?= htmlspecialchars($app['experience_level']) ?></p>
                                <p><strong>Applied:</strong> <?= $app['applied_at'] ?></p>
                            </div>
                            <?php if ($app['status'] === 'pending'): ?>
                                <div class="action-buttons">
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="application_id" value="<?= $app['application_id'] ?>">
                                        <button type="submit" name="action" value="accepted" class="btn btn-accept">✅ Accept</button>
                                    </form>
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="application_id" value="<?= $app['application_id'] ?>">
                                        <button type="submit" name="action" value="rejected" class="btn btn-reject">❌ Reject</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-data">No applications found.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Company Profile Page -->
        <div class="page-content <?= $current_page === 'company_profile' ? 'active' : '' ?>">
            <div class="section">
                <h2>Company Information</h2>
                <div class="company-grid">
                    <div class="company-item">
                        <label>Company Name</label>
                        <p><?= htmlspecialchars($company['company_name']) ?></p>
                    </div>
                    <div class="company-item">
                        <label>Email</label>
                        <p><?= htmlspecialchars($company['email']) ?></p>
                    </div>
                    <div class="company-item">
                        <label>Phone</label>
                        <p><?= htmlspecialchars($company['phone']) ?></p>
                    </div>
                    <div class="company-item">
                        <label>Address</label>
                        <p><?= htmlspecialchars($company['address']) ?></p>
                    </div>
                    <div class="company-item">
                        <label>Contact Person</label>
                        <p><?= htmlspecialchars($company['contact_person']) ?></p>
                    </div>
                    <div class="company-item">
                        <label>Contact Position</label>
                        <p><?= htmlspecialchars($company['contact_position']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>