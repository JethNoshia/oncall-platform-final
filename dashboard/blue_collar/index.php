<?php
session_start();
require_once '../../config/database.php';

// ✅ Check if user is logged in and is blue_collar
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'blue_collar') {
    header('Location: ../../auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// ✅ Handle profile update
if (isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $fullName = trim($_POST['fullName']);
    $municipality = trim($_POST['municipality']);
    $jobSkills = trim($_POST['jobSkills']);

    $stmt = $pdo->prepare("UPDATE blue_collar_workers 
                           SET full_name = ?, municipality = ?, job_skills = ? 
                           WHERE user_id = ?");
    $stmt->execute([$fullName, $municipality, $jobSkills, $user_id]);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ✅ Fetch worker profile data
$stmt = $pdo->prepare("SELECT full_name, municipality, job_skills, payment_status 
                       FROM blue_collar_workers WHERE user_id = ?");
$stmt->execute([$user_id]);
$worker = $stmt->fetch(PDO::FETCH_ASSOC);

$current_page = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OnCall - Blue Collar Dashboard</title>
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
            cursor: pointer;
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

        /* Profile Cards */
        .profile-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .profile-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #ff9500;
        }

        .profile-card h3 {
            color: #ff9500;
            font-size: 18px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-item {
            padding: 12px;
            background: #f8fafc;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .info-item:last-child {
            margin-bottom: 0;
        }

        .info-label {
            display: block;
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .info-value {
            color: #1e293b;
            font-size: 15px;
            font-weight: 500;
        }

        .status-paid {
            background: #d1fae5;
            color: #10b981;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .status-pending {
            background: #fee2e2;
            color: #ef4444;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .edit-profile-btn {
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
            margin-top: 15px;
        }

        .edit-profile-btn:hover {
            background: #e68600;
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

        /* Status Badges */
        .status-badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
        }

        .status-pending-badge {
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

        .status-done {
            background: #dbeafe;
            color: #1e40af;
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

        .action-btn[data-action="accept"] {
            background: #10b981;
            color: white;
        }

        .action-btn[data-action="accept"]:hover {
            background: #059669;
        }

        .action-btn[data-action="reject"] {
            background: #ef4444;
            color: white;
        }

        .action-btn[data-action="reject"]:hover {
            background: #dc2626;
        }

        .delete-btn {
            padding: 8px 16px;
            background: #64748b;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .delete-btn:hover {
            background: #475569;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #64748b;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.6);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f1f5f9;
        }

        .modal-header h2 {
            font-size: 20px;
            color: #ff9500;
            margin: 0;
            padding: 0;
            border: none;
        }

        .close {
            font-size: 28px;
            font-weight: 400;
            color: #64748b;
            cursor: pointer;
            transition: all 0.3s;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .close:hover {
            background: #f1f5f9;
            color: #ef4444;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #475569;
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ff9500;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn-primary {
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

        .btn-primary:hover {
            background: #e68600;
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 20px;
            }

            .profile-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-btn, .delete-btn {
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
                <li><a href="?page=dashboard" class="<?= $current_page === 'dashboard' ? 'active' : '' ?>">Dashboard</a></li>
                <li><a href="?page=requests" class="<?= $current_page === 'requests' ? 'active' : '' ?>">Service Requests</a></li>
                <li><a href="#" onclick="openModal('editProfileModal')">Edit Profile</a></li>
            </ul>

            <div class="user-section">
                <div class="notification-icon">
                    <span>🔔</span>
                    <div class="notification-badge" id="pendingCount">0</div>
                </div>
                <div class="user-profile">
                    <div class="user-avatar">
                        <?= strtoupper(substr($worker['full_name'] ?? 'U', 0, 2)) ?>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?= htmlspecialchars($worker['full_name'] ?? 'Worker') ?></div>
                        <div class="user-role">Blue Collar Worker</div>
                    </div>
                </div>
                <a href="../../auth/logout.php" class="logout-btn">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <!-- Dashboard Page -->
        <div class="page-content <?= $current_page === 'dashboard' ? 'active' : '' ?>">
            <div class="profile-grid">
                <div class="profile-card">
                    <h3><i class="fas fa-user"></i> Personal Information</h3>
                    <div class="info-item">
                        <span class="info-label">Name</span>
                        <div class="info-value"><?= htmlspecialchars($worker['full_name']) ?></div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Location</span>
                        <div class="info-value"><?= htmlspecialchars($worker['municipality'] ?? 'Not set') ?></div>
                    </div>
                    <button class="edit-profile-btn" onclick="openModal('editProfileModal')">
                        <i class="fas fa-edit"></i> Edit Profile
                    </button>
                </div>

                <div class="profile-card">
                    <h3><i class="fas fa-tools"></i> Skills & Expertise</h3>
                    <div class="info-item">
                        <span class="info-label">Skills</span>
                        <div class="info-value"><?= htmlspecialchars($worker['job_skills'] ?? 'No skills listed yet') ?></div>
                    </div>
                </div>

                <div class="profile-card">
                    <h3><i class="fas fa-money-bill-wave"></i> Payment Status</h3>
                    <div class="info-item">
                        <span class="info-label">Status</span>
                        <div class="info-value">
                            <span class="<?= ($worker['payment_status']==='paid') ? 'status-paid' : 'status-pending' ?>">
                                <?= strtoupper(htmlspecialchars($worker['payment_status'] ?? 'pending')) ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="section">
                <h2><i class="fas fa-clipboard-list"></i> Recent Service Requests</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Requester</th>
                            <th>Status</th>
                            <th>Requested At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="recent-requests-body">
                        <tr>
                            <td colspan="4" class="empty-state">Loading...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Service Requests Page -->
        <div class="page-content <?= $current_page === 'requests' ? 'active' : '' ?>">
            <div class="section">
                <h2><i class="fas fa-clipboard-list"></i> All Service Requests</h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Requester</th>
                            <th>Status</th>
                            <th>Requested At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="requests-body">
                        <tr>
                            <td colspan="4" class="empty-state">Loading...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div id="editProfileModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-user-edit"></i> Edit Profile</h2>
                <span class="close" onclick="closeModal('editProfileModal')">&times;</span>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="action" value="update_profile">
                <div class="form-group">
                    <label for="fullName"><i class="fas fa-user"></i> Full Name</label>
                    <input type="text" id="fullName" name="fullName" value="<?= htmlspecialchars($worker['full_name']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="municipality"><i class="fas fa-map-marker-alt"></i> Municipality</label>
                    <input type="text" id="municipality" name="municipality" value="<?= htmlspecialchars($worker['municipality']) ?>">
                </div>
                <div class="form-group">
                    <label for="jobSkills"><i class="fas fa-tools"></i> Skills</label>
                    <textarea id="jobSkills" name="jobSkills" rows="4" placeholder="e.g., Plumbing, Electrical work, Carpentry"><?= htmlspecialchars($worker['job_skills']) ?></textarea>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </form>
        </div>
    </div>

    <script>
        // Modal functions
        function openModal(id) {
            document.getElementById(id).style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('editProfileModal');
            if (event.target === modal) {
                closeModal('editProfileModal');
            }
        }

        // ✅ Fetch Requests and Render Table
        function fetchRequests() {
            fetch('fetch_requests.php')
            .then(res => res.json())
            .then(data => {
                const tbody = document.getElementById('requests-body');
                const recentTbody = document.getElementById('recent-requests-body');
                
                if (!tbody && !recentTbody) return;

                const pendingCount = data.filter(req => req.status === 'pending').length;
                document.getElementById('pendingCount').textContent = pendingCount;

                if (data.length === 0) {
                    const emptyRow = `<tr><td colspan="4" class="empty-state">No service requests yet.</td></tr>`;
                    if (tbody) tbody.innerHTML = emptyRow;
                    if (recentTbody) recentTbody.innerHTML = emptyRow;
                    return;
                }

                const renderRows = (targetBody, dataSlice) => {
                    if (!targetBody) return;
                    targetBody.innerHTML = '';
                    
                    dataSlice.forEach(req => {
                        let actionButtons = '<div class="action-buttons">';
                        
                        if(req.status === 'pending'){
                            actionButtons += `
                                <button class="action-btn" data-id="${req.id}" data-action="accept">
                                    <i class="fas fa-check"></i> Accept
                                </button>
                                <button class="action-btn" data-id="${req.id}" data-action="reject">
                                    <i class="fas fa-times"></i> Reject
                                </button>
                            `;
                        } else {
                            actionButtons += `
                                <button class="delete-btn" data-id="${req.id}">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            `;
                        }
                        actionButtons += '</div>';

                        let statusClass = 'status-pending-badge';
                        if(req.status === 'accepted') statusClass = 'status-accepted';
                        if(req.status === 'rejected') statusClass = 'status-rejected';
                        if(req.status === 'done') statusClass = 'status-done';

                        const statusBadge = `<span class="status-badge ${statusClass}">${req.status.charAt(0).toUpperCase() + req.status.slice(1)}</span>`;

                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>${req.requester_name}</td>
                            <td>${statusBadge}</td>
                            <td>${req.created_at}</td>
                            <td>${actionButtons}</td>
                        `;
                        targetBody.appendChild(tr);
                    });
                };

                if (tbody) renderRows(tbody, data);
                if (recentTbody) renderRows(recentTbody, data.slice(0, 5));
            })
            .catch(err => console.error(err));
        }

        // Initial fetch + poll every 5 seconds
        fetchRequests();
        setInterval(fetchRequests, 5000);

        // ✅ Handle Accept / Reject / Delete clicks
        document.addEventListener('click', function(e){
            const target = e.target.closest('.action-btn, .delete-btn');
            if (!target) return;

            if(target.classList.contains('action-btn')){
                const requestId = target.dataset.id;
                const action = target.dataset.action;

                fetch('update_request.php',{
                    method:'POST',
                    headers:{'Content-Type':'application/x-www-form-urlencoded'},
                    body:`request_id=${requestId}&action=${action}`
                })
                .then(res=>res.json())
                .then(data=>{
                    if(data.success) fetchRequests();
                    else alert('Failed to update request.');
                }).catch(err=>{console.error(err); alert('Error updating request.');});
            }

            if(target.classList.contains('delete-btn')){
                const requestId = target.dataset.id;
                if(!confirm('Are you sure you want to delete this request?')) return;

                fetch('delete_request.php',{
                    method:'POST',
                    headers:{'Content-Type':'application/x-www-form-urlencoded'},
                    body:`request_id=${requestId}`
                })
                .then(res=>res.json())
                .then(data=>{
                    if(data.success) fetchRequests();
                    else alert('Failed to delete request.');
                }).catch(err=>{console.error(err); alert('Error deleting request.');});
            }
        });
    </script>
</body>
</html>