<?php
session_start();
require_once '../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Safe access with null coalescing operator (avoids undefined index warnings)
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        // ✅ Match ONLY by username (since no email column)
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // ✅ Secure session
            session_regenerate_id(true);

            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['role']      = $user['role'];

            // ✅ Redirect user by role
            switch ($user['role']) {
                case 'service_requester':
                    header("Location: ../dashboard/service_requester/index.php");
                    break;
                case 'blue_collar':
                    header("Location: ../dashboard/blue_collar/index.php");
                    break;
                case 'white_collar':
                    header("Location: ../dashboard/white_collar/index.php");
                    break;
                case 'employer':
                    header("Location: ../dashboard/employer/index.php");
                    break;
                default:
                    header("Location: ../index.php");
            }
            exit;
        } else {
            $error = "❌ Invalid username or password.";
        }
    } else {
        $error = "⚠ Please enter both username and password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - OnCall</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Welcome Back</h2>
            <p>Sign in to your OnCall account</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error-messages">
                <p class="error"><?php echo htmlspecialchars($error); ?></p>
            </div>
        <?php endif; ?>

        <form method="POST" class="auth-form">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group" style="white-space: nowrap;">
                <label for="show_password" style="display: inline-flex; align-items: center; gap: 0.5em; cursor: pointer;">
                    <input type="checkbox" id="show_password" onclick="togglePasswordVisibility()">
                    Show Password
                </label>
            </div>

            <script>
                function togglePasswordVisibility() {
                    const passwordInput = document.getElementById('password');
                    passwordInput.type = (passwordInput.type === 'password') ? 'text' : 'password';
                }
            </script>

            <button type="submit" class="btn-primary btn-full">Sign In</button>
        </form>

        <div class="auth-footer">
            <p>Don't have an account? <a href="registerMain.php">Create one here</a></p>
            <p><a href="../index.php">← Back to Home</a></p>
        </div>
    </div>
</div>
</body>
</html>
