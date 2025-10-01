<?php
session_start();
require_once '../../config/database.php';

// Protect page: only service_requesters
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'service_requester') {
    header("Location: ../../auth/login.php");
    exit;
}

$requester_id = $_SESSION['user_id'];

// Handle search filters
$skill = $_GET['skill'] ?? '';
$municipality = $_GET['municipality'] ?? '';

$query = "SELECT * FROM blue_collar_workers WHERE 1=1";
$params = [];

if (!empty($skill)) {
    $query .= " AND job_skills LIKE ?";
    $params[] = "%$skill%";
}
if (!empty($municipality)) {
    $query .= " AND municipality LIKE ?";
    $params[] = "%$municipality%";
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$workers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$current_page = $_GET['page'] ?? 'find_workers';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OnCall - Service Requester Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        /* Worker Cards */
        .worker-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 20px;
        }

        .worker-card {
            background: white;
            border: 2px solid #e2e8f0;
            padding: 20px;
            border-radius: 12px;
            transition: all 0.3s;
        }

        .worker-card:hover {
            border-color: #ff9500;
            box-shadow: 0 4px 12px rgba(255, 149, 0, 0.1);
        }

        .worker-name {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 15px;
        }

        .worker-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 15px;
        }

        .worker-info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #475569;
            font-size: 14px;
        }

        .worker-info-item i {
            color: #ff9500;
            width: 20px;
        }

        .worker-info-item a {
            color: #ff9500;
            text-decoration: none;
            font-weight: 600;
        }

        .worker-info-item a:hover {
            text-decoration: underline;
        }

        .hire-btn {
            width: 100%;
            padding: 12px;
            background: #ff9500;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .hire-btn:hover {
            background: #e68600;
        }

        .no-results {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        /* Table Styles */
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

        .table tbody tr:hover {
            background: #f8fafc;
        }

        .table td a {
            color: #ff9500;
            text-decoration: none;
            font-weight: 600;
        }

        .table td a:hover {
            text-decoration: underline;
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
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

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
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

        .btn-delete {
            background: #64748b;
            color: white;
        }

        .btn-delete:hover {
            background: #475569;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 20px;
            }

            .search-form {
                flex-direction: column;
            }

            .worker-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-btn {
                width: 100%;
            }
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
                <li><a href="?page=find_workers" class="<?= $current_page === 'find_workers' ? 'active' : '' ?>">Find Workers</a></li>
                <li><a href="?page=my_requests" class="<?= $current_page === 'my_requests' ? 'active' : '' ?>">My Requests</a></li>
            </ul>

            <div class="user-section">
                <div class="notification-icon">
                    <span>🔔</span>
                    <div class="notification-badge" id="pendingCount">0</div>
                </div>
                <div class="user-profile">
                    <div class="user-avatar">
                        <?= strtoupper(substr($_SESSION['username'] ?? 'U', 0, 2)) ?>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></div>
                        <div class="user-role">Service Requester</div>
                    </div>
                </div>
                <a href="../../auth/logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Search Bar Section -->
    <div class="search-section">
        <div class="search-container">
            <h1 class="search-title">Find Skilled Workers</h1>
            <form class="search-form" method="GET" action="">
                <input type="hidden" name="page" value="find_workers">
                <div class="form-group">
                    <label for="skill">Skill or Job Type</label>
                    <input type="text" id="skill" name="skill" placeholder="e.g., Plumber, Electrician, Carpenter" value="<?= htmlspecialchars($skill) ?>">
                </div>
                <div class="form-group">
                    <label for="municipality">Municipality</label>
                    <input type="text" id="municipality" name="municipality" placeholder="e.g., Manila, Quezon City" value="<?= htmlspecialchars($municipality) ?>">
                </div>
                <button type="submit" class="search-btn">Search Workers</button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Find Workers Page -->
        <div class="page-content <?= $current_page === 'find_workers' ? 'active' : '' ?>">
            <div class="section">
                <h2><i class="fas fa-users"></i> Available Workers (<?= count($workers) ?>)</h2>
                <?php if ($workers): ?>
                    <div class="worker-grid">
                        <?php foreach ($workers as $w): ?>
                            <div class="worker-card">
                                <div class="worker-name"><?= htmlspecialchars($w['full_name']) ?></div>
                                <div class="worker-info">
                                    <div class="worker-info-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span><?= htmlspecialchars($w['municipality']) ?></span>
                                    </div>
                                    <div class="worker-info-item">
                                        <i class="fas fa-tools"></i>
                                        <span><?= htmlspecialchars($w['job_skills']) ?></span>
                                    </div>
                                    <div class="worker-info-item">
                                        <i class="fas fa-phone"></i>
                                        <a href="tel:<?= $w['phone'] ?>"><?= $w['phone'] ?></a>
                                    </div>
                                </div>
                                <form action="hire.php" method="post">
                                    <input type="hidden" name="worker_id" value="<?= $w['user_id'] ?>">
                                    <button type="submit" class="hire-btn"><i class="fas fa-user-plus"></i> Hire Worker</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-results">
                        <i class="fas fa-search" style="font-size: 3rem; color: #ff9500; margin-bottom: 1rem; opacity: 0.5;"></i>
                        <p>No workers found matching your search criteria.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- My Requests Page -->
        <div class="page-content <?= $current_page === 'my_requests' ? 'active' : '' ?>">
            <div class="section">
                <h2><i class="fas fa-list-alt"></i> Your Service Requests</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Worker</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Requested At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="requests-body">
                        <tr>
                            <td colspan="5" class="empty-state">Loading...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Fetch and display service requests
        function fetchRequests() {
            fetch('fetch_my_request.php')
                .then(res => res.json())
                .then(data => {
                    const tbody = document.getElementById('requests-body');
                    if (!tbody) return;
                    
                    tbody.innerHTML = '';

                    const pendingCount = data.filter(req => req.status === 'pending').length;
                    document.getElementById('pendingCount').textContent = pendingCount;

                    if (data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="5" class="empty-state">No service requests yet.</td></tr>';
                        return;
                    }

                    data.forEach(req => {
                        const tr = document.createElement('tr');
                        let actions = '<div class="action-buttons">';

                        if(req.status === 'pending'){
                            actions += `<button class="action-btn btn-accept" data-id="${req.id}" data-action="accept"><i class="fas fa-check"></i> Accept</button>
                                        <button class="action-btn btn-reject" data-id="${req.id}" data-action="reject"><i class="fas fa-times"></i> Reject</button>`;
                        }

                        actions += `<button class="action-btn btn-delete" data-id="${req.id}" data-action="delete"><i class="fas fa-trash"></i> Delete</button>`;
                        actions += '</div>';

                        let statusClass = 'status-' + req.status;
                        let statusBadge = `<span class="status-badge ${statusClass}">${req.status.charAt(0).toUpperCase() + req.status.slice(1)}</span>`;

                        tr.innerHTML = `
                            <td>${req.worker_name}</td>
                            <td><a href="tel:${req.phone}"><i class="fas fa-phone"></i> ${req.phone}</a></td>
                            <td>${statusBadge}</td>
                            <td>${req.created_at}</td>
                            <td>${actions}</td>
                        `;
                        tbody.appendChild(tr);
                    });
                })
                .catch(err => console.error(err));
        }

        // Poll every 5 seconds
        setInterval(fetchRequests, 5000);
        fetchRequests();

        // Handle Accept / Reject / Delete dynamically
        document.addEventListener('click', function(e){
            if(e.target.closest('.action-btn')){
                const btn = e.target.closest('.action-btn');
                const requestId = btn.dataset.id;
                const action = btn.dataset.action;

                fetch('update_request.php', {
                    method:'POST',
                    headers:{'Content-Type':'application/x-www-form-urlencoded'},
                    body:`request_id=${requestId}&action=${action}`
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success){
                        fetchRequests();
                    } else {
                        alert('Action failed!');
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Error processing request.');
                });
            }
        });
    </script>
</body>
</html>