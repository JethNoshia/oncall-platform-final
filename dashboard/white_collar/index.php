<?php
session_start();
include(__DIR__ . '/../../config/database.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'white_collar') {
    header("Location: ../../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Profile
$stmt = $pdo->prepare("SELECT u.username, w.* FROM users u LEFT JOIN white_collar_workers w ON u.user_id=w.user_id WHERE u.user_id=?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch(PDO::FETCH_ASSOC);

// ✅ Applied jobs
$stmt = $pdo->prepare("
SELECT j.title, j.description, c.company_name, a.status
FROM applications a
JOIN jobs j ON a.job_id = j.job_id
JOIN companies c ON j.company_id = c.id
WHERE a.worker_id=?
ORDER BY a.applied_at DESC
");
$stmt->execute([$user_id]);
$applied_jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ✅ Available jobs with search filtering
$search_title = $_GET['job_title'] ?? '';
$search_location = $_GET['location'] ?? '';

$sql = "
SELECT j.job_id, j.title, j.description, j.location, c.company_name
FROM jobs j
JOIN companies c ON j.company_id = c.id
WHERE 1=1
";

$params = [];
if (!empty($search_title)) {
    $sql .= " AND j.title LIKE ?";
    $params[] = '%' . $search_title . '%';
}
if (!empty($search_location)) {
    $sql .= " AND j.location LIKE ?";
    $params[] = '%' . $search_location . '%';
}
$sql .= " ORDER BY j.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$available_jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ✅ Handle apply
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['job_id'])) {
    $job_id = $_POST['job_id'];
    $check = $pdo->prepare("SELECT * FROM applications WHERE job_id=? AND worker_id=?");
    $check->execute([$job_id, $user_id]);
    if ($check->rowCount() == 0) {
        $insert = $pdo->prepare("INSERT INTO applications (job_id,worker_id) VALUES (?,?)");
        $insert->execute([$job_id, $user_id]);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $error = "You already applied for this job.";
    }
}

$current_page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html>

<head>
    <title>OnCall - White Collar Dashboard</title>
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
            background: #10b981;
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

        .profile-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .profile-item {
            padding: 15px;
            background: #f8fafc;
            border-radius: 8px;
        }

        .profile-item label {
            display: block;
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .profile-item p {
            color: #1e293b;
            font-size: 15px;
            font-weight: 500;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
        }

        .status-pending {
            color: #f59e0b;
            background: #fef3c7;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-accepted {
            color: #10b981;
            background: #d1fae5;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
        }

        .status-rejected {
            color: #ef4444;
            background: #fee2e2;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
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
            border-color: #4f46e5;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.1);
        }

        .job-card h4 {
            color: #1e293b;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .job-card .company {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .apply-btn {
            padding: 10px 24px;
            background: #10b981;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: background 0.3s;
            margin-top: 10px;
        }

        .apply-btn:hover {
            background: #059669;
        }

        .error-msg {
            background: #fee2e2;
            color: #dc2626;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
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
                <li><a href="?page=find_jobs" class="<?= $current_page === 'find_jobs' ? 'active' : '' ?>">Find Jobs</a></li>
                <li><a href="?page=companies" class="<?= $current_page === 'companies' ? 'active' : '' ?>">Companies</a></li>
                <li><a href="?page=applications" class="<?= $current_page === 'applications' ? 'active' : '' ?>">My Applications</a></li>
            </ul>

            <div class="user-section">
                <div class="notification-icon">
                    <span>🔔</span>
                    <div class="notification-badge">2</div>
                </div>
                <div class="user-profile">
                    <div class="user-avatar">
                        <?= strtoupper(substr($profile['username'] ?? 'U', 0, 2)) ?>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?= htmlspecialchars($profile['username'] ?? 'User') ?></div>
                        <div class="user-role"><p><?= htmlspecialchars($profile['skills'] ?? 'N/A') ?></p></div>
                    </div>
                </div>
                <a href="../../auth/logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Search Bar Section -->
    <div class="search-section">
        <div class="search-container">
            <h1 class="search-title">Find Your Next Opportunity</h1>
            <form class="search-form" method="GET" action="">
                <input type="hidden" name="page" value="<?= htmlspecialchars($current_page) ?>">
                <div class="form-group">
                    <label for="job_title">Job Title or Keywords</label>
                    <input type="text" id="job_title" name="job_title" placeholder="e.g. Software Developer, Marketing" value="<?= htmlspecialchars($search_title) ?>">
                </div>
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" placeholder="e.g. Manila, Cebu" value="<?= htmlspecialchars($search_location) ?>">
                </div>
                <button type="submit" class="search-btn">Search Jobs</button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <?php if (isset($error)): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- Dashboard Page -->
        <div class="page-content <?= $current_page === 'dashboard' ? 'active' : '' ?>">
            <div class="section">
                <h2>Profile Information</h2>
                <div class="profile-grid">
                    <div class="profile-item">
                        <label>Email</label>
                        <p><?= htmlspecialchars($profile['email'] ?? 'N/A') ?></p>
                    </div>
                    <div class="profile-item">
                        <label>Phone</label>
                        <p><?= htmlspecialchars($profile['phone'] ?? 'N/A') ?></p>
                    </div>
                    <div class="profile-item">
                        <label>Location</label>
                        <p><?= htmlspecialchars($profile['location'] ?? 'N/A') ?></p>
                    </div>
                    <div class="profile-item">
                        <label>Role Type</label>
                        <p><?= htmlspecialchars($profile['role_type'] ?? 'N/A') ?></p>
                    </div>
                    <div class="profile-item">
                        <label>Company Name</label>
                        <p><?= htmlspecialchars($profile['company_name'] ?? 'N/A') ?></p>
                    </div>
                    <div class="profile-item">
                        <label>Job Title</label>
                        <p><?= htmlspecialchars($profile['job_title'] ?? 'N/A') ?></p>
                    </div>
                    <div class="profile-item">
                        <label>Industry</label>
                        <p><?= htmlspecialchars($profile['industry'] ?? 'N/A') ?></p>
                    </div>
                    <div class="profile-item">
                        <label>Skills</label>
                        <p><?= htmlspecialchars($profile['skills'] ?? 'N/A') ?></p>
                    </div>
                    <div class="profile-item">
                        <label>Experience</label>
                        <p><?= htmlspecialchars($profile['experience_level'] ?? 'N/A') ?></p>
                    </div>
                </div>
            </div>

            <div class="section">
                <h2>Recent Applications</h2>
                <?php if ($applied_jobs): ?>
                    <table class="table">
                        <tr>
                            <th>Job</th>
                            <th>Company</th>
                            <th>Description</th>
                            <th>Status</th>
                        </tr>
                        <?php foreach (array_slice($applied_jobs, 0, 5) as $job): ?>
                            <tr>
                                <td><?= htmlspecialchars($job['title']) ?></td>
                                <td><?= htmlspecialchars($job['company_name']) ?></td>
                                <td><?= htmlspecialchars(substr($job['description'], 0, 100)) ?>...</td>
                                <td><span class="status-<?= $job['status'] ?>"><?= ucfirst($job['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>No applications yet. Start applying to jobs!</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Find Jobs Page -->
        <div class="page-content <?= $current_page === 'find_jobs' ? 'active' : '' ?>">
            <div class="section">
                <h2>Available Jobs (<?= count($available_jobs) ?>)</h2>
                <?php if ($available_jobs): ?>
                    <?php foreach ($available_jobs as $job): ?>
                        <div class="job-card">
                            <h4><?= htmlspecialchars($job['title']) ?></h4>
                            <p class="company"><?= htmlspecialchars($job['company_name']) ?> • <?= htmlspecialchars($job['location']) ?></p>
                            <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>
                            <form method="post">
                                <input type="hidden" name="job_id" value="<?= $job['job_id'] ?>">
                                <button type="submit" class="apply-btn">Apply Now</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No jobs found matching your criteria. Try adjusting your search.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Companies Page -->
        <div class="page-content <?= $current_page === 'companies' ? 'active' : '' ?>">
            <div class="section">
                <h2>Companies</h2>
                <p>Companies listing coming soon...</p>
            </div>
        </div>

        <!-- My Applications Page -->
        <div class="page-content <?= $current_page === 'applications' ? 'active' : '' ?>">
            <div class="section">
                <h2>My Applications</h2>
                <?php if ($applied_jobs): ?>
                    <table class="table">
                        <tr>
                            <th>Job</th>
                            <th>Company</th>
                            <th>Description</th>
                            <th>Status</th>
                        </tr>
                        <?php foreach ($applied_jobs as $job): ?>
                            <tr>
                                <td><?= htmlspecialchars($job['title']) ?></td>
                                <td><?= htmlspecialchars($job['company_name']) ?></td>
                                <td><?= htmlspecialchars($job['description']) ?></td>
                                <td><span class="status-<?= $job['status'] ?>"><?= ucfirst($job['status']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php else: ?>
                    <p>No applications yet. Browse available jobs and start applying!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>