<!-- auth/logout.php - Logout Handler -->
<?php
session_start();

// Clear all session variables
$_SESSION = array();

// Destroy the session cookie
if (ini_get(option: "session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(name: session_name(), value: '', expires_or_options: time() - 42000,
        path: $params["path"], domain: $params["domain"],
        secure: $params["secure"], httponly: $params["httponly"]
    );
}

// Finally, destroy the session
session_destroy();

// Redirect to login page with logout message
header(header: 'Location: login.php?message=logged_out');
exit;
?>

<!-- Updated auth/login.php with proper redirects -->
<?php
session_start();
require_once '../config/database.php';

$errors = [];
$message = '';

// Check for logout message
if (isset($_GET['message']) && $_GET['message'] === 'logged_out') {
    $message = 'You have been successfully logged out.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_email = trim(string: $_POST['username_email']);
    $password = $_POST['password'];
    
    if (empty($username_email)) $errors[] = "Username or email is required";
    if (empty($password)) $errors[] = "Password is required";
    
    if (empty($errors)) {
        // Check by username, email, or phone
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ? OR phone = ?");
        $stmt->execute([$username_email, $username_email, $username_email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify(password: $password, hash: $user['password_hash'])) {
            if ($user['is_active']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_type'] = $user['user_type'];
                $_SESSION['full_name'] = ($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '');
                
                // Redirect based on user type to correct dashboard
                switch ($user['user_type']) {
                    case 'blue_collar':
                        header(header: 'Location: ../dashboard/blue_collar/');
                        break;
                    case 'white_collar':
                        header(header: 'Location: ../dashboard/white_collar/');
                        break;
                    case 'client':
                        header(header: 'Location: ../dashboard/service_requester/');
                        break;
                    case 'admin':
                        header('Location: ../dashboard/admin/');
                        break;
                    default:
                        header('Location: ../dashboard/employer/');
                }
                exit;
            } else {
                $errors[] = "Your account has been deactivated. Please contact support.";
            }
        } else {
            $errors[] = "Invalid login credentials";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - OnCall</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Login page styling */
        :root {
            --primary-color: #f59e0b;
            --secondary-color: #d97706;
            --accent-color: #fbbf24;
            --primary-dark: #92400e;
            --primary-light: #fef3c7;
            --gold-gradient: linear-gradient(135deg, #fbbf24 0%, #f59e0b 50%, #d97706 100%);
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
            --background: #ffffff;
            --surface: #fffbeb;
            --border: #e5e7eb;
            --success: #10b981;
            --error: #ef4444;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            padding: 0;
        }

        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, var(--surface) 0%, white 100%);
            position: relative;
        }

        .auth-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(251, 191, 36, 0.05) 0%, rgba(245, 158, 11, 0.05) 100%);
            pointer-events: none;
        }

        .auth-card {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            position: relative;
            z-index: 1;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .auth-header h2 {
            font-size: 2.2rem;
            background: var(--gold-gradient);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            font-weight: 800;
        }

        .auth-header p {
            color: var(--text-secondary);
            font-size: 1rem;
        }

        .success-message {
            background: var(--primary-light);
            border: 1px solid var(--accent-color);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 2rem;
            text-align: center;
            color: var(--primary-dark);
            font-weight: 600;
        }

        .error-messages {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border-left: 5px solid var(--error);
        }

        .error-messages .error {
            color: var(--error);
            margin: 0.5rem 0;
            font-weight: 500;
            display: flex;
            align-items: center;
        }

        .form-group {
            margin-bottom: 2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.75rem;
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.95rem;
        }

        .form-group input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
            transform: translateY(-1px);
        }

        .password-input-group {
            position: relative;
        }

        .password-input-group input {
            padding-right: 60px;
        }

        .password-toggle {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            background: var(--secondary-color);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .checkbox-label input {
            margin-right: 0.5rem;
            width: auto;
        }

        .forgot-link {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-primary {
            width: 100%;
            padding: 18px 24px;
            font-size: 1.1rem;
            font-weight: 700;
            border-radius: 12px;
            background: var(--gold-gradient);
            border: none;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2rem;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.4);
        }

        .auth-divider {
            text-align: center;
            margin: 2rem 0;
            position: relative;
        }

        .auth-divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: var(--border);
        }

        .auth-divider span {
            background: white;
            padding: 0 1rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .signup-options h3 {
            text-align: center;
            color: var(--text-primary);
            margin-bottom: 1rem;
        }

        .signup-buttons {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .signup-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            border: 2px solid var(--border);
            border-radius: 12px;
            text-decoration: none;
            color: var(--text-primary);
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .signup-btn:hover {
            border-color: var(--primary-color);
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        .signup-icon {
            font-size: 1.2rem;
            margin-right: 0.75rem;
        }

        .auth-footer {
            text-align: center;
            margin-top: 2rem;
            color: var(--text-secondary);
        }

        .auth-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .auth-card {
                padding: 2rem;
                margin: 1rem;
            }

            .auth-header h2 {
                font-size: 1.8rem;
            }

            .form-options {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2>Welcome Back to OnCall</h2>
                <p>Sign in to access your dashboard</p>
            </div>

            <?php if ($message): ?>
                <div class="success-message">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="error-messages">
                    <?php foreach ($errors as $error): ?>
                        <p class="error"><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="username_email">Username, Email, or Phone</label>
                    <input type="text" id="username_email" name="username_email" required 
                           value="<?php echo htmlspecialchars($_POST['username_email'] ?? ''); ?>"
                           placeholder="Enter your username, email, or phone number">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-input-group">
                        <input type="password" id="password" name="password" required 
                               placeholder="Enter your password">
                        <button type="button" class="password-toggle" data-target="password">
                            <span class="toggle-text">Show</span>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember_me">
                        Remember me
                    </label>
                    <a href="forgot-password.php" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="btn-primary">Sign In</button>
            </form>

            <div class="auth-divider">
                <span>New to OnCall?</span>
            </div>

            <div class="signup-options">
                <h3>Create Account:</h3>
                <div class="signup-buttons">
                    <a href="register.php?type=blue_collar" class="signup-btn">
                        <span class="signup-icon">🔧</span>
                        <span>Blue Collar Worker</span>
                    </a>
                    <a href="register.php?type=white_collar" class="signup-btn">
                        <span class="signup-icon">💼</span>
                        <span>White Collar Professional</span>
                    </a>
                    <a href="register.php?type=client" class="signup-btn">
                        <span class="signup-icon">👤</span>
                        <span>Client</span>
                    </a>
                </div>
            </div>

            <div class="auth-footer">
                <p><a href="../index.php">← Back to Home</a></p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Password toggle functionality
            const passwordToggle = document.querySelector('.password-toggle');
            if (passwordToggle) {
                passwordToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('data-target');
                    const targetInput = document.getElementById(targetId);
                    const toggleText = this.querySelector('.toggle-text');
                    
                    if (targetInput.type === 'password') {
                        targetInput.type = 'text';
                        toggleText.textContent = 'Hide';
                    } else {
                        targetInput.type = 'password';
                        toggleText.textContent = 'Show';
                    }
                });
            }
        });
    </script>
</body>
</html>