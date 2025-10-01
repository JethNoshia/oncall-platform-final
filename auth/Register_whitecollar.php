<?php
include "db.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['register'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone_number'];
    $location = $_POST['location'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role_type = $_POST['role_type'];
    $company_name = $_POST['company_name'] ?? null;
    $job_title = $_POST['job_title'] ?? null;
    $industry = $_POST['industry'] ?? null;
    $skills = $_POST['skills'] ?? null;
    $experience_level = $_POST['experience_level'] ?? null;

    // Check duplicate username/email
    $check = $conn->prepare("SELECT user_id FROM users WHERE username=? OR username=?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) {
        $error = "Username or email already exists!";
    } else {
        // Insert into users
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'white_collar')");
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $user_id = $stmt->insert_id;

        // Insert into white_collar_workers
        $stmt2 = $conn->prepare("INSERT INTO white_collar_workers (user_id, email, phone, location, role_type, company_name, job_title, industry, skills, experience_level) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt2->bind_param("isssssssss", $user_id, $email, $phone, $location, $role_type, $company_name, $job_title, $industry, $skills, $experience_level);
        $stmt2->execute();

        // Generate payment reference
        $reference = strtoupper(bin2hex(random_bytes(4))); // 8-char reference
        $_SESSION['payment_user_id'] = $user_id;
        $_SESSION['payment_reference'] = $reference;

        // Insert payment record
        $amount = 1500;
        $stmt3 = $conn->prepare("INSERT INTO payments (user_id, reference_number, amount, status) VALUES (?, ?, ?, 'pending')");
        $stmt3->bind_param("isi", $user_id, $reference, $amount);
        $stmt3->execute();

        // Redirect to payment page
        header("Location: Whitecollar_payment.php");
        exit;
    }
}
?>

<!-- HTML Form -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>White Collar Registration - OnCall</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .main-container {
            display: grid;
            grid-template-columns: 480px 1fr;
            max-width: 1100px;
            width: 100%;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .left-section {
            background: linear-gradient(180deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            padding: 80px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-content h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 24px;
            line-height: 1.1;
        }

        .left-section i {
            font-size: 1.3rem;
            display: block;
            margin-bottom: 2rem;
            font-style: italic;
            color: #ffffffff;
        }

        .features-list {
            list-style: none;
        }

        .features-list li {
            font-size: 16px;
            padding: 14px 0;
            padding-left: 32px;
            position: relative;
            opacity: 0.95;
            display: flex;
            align-items: flex-start;
        }

        .features-list li::before {
            content: "✓";
            position: absolute;
            left: 0;
            top: 14px;
            font-weight: bold;
            font-size: 20px;
            line-height: 1;
        }

        .right-section {
            padding: 60px 55px;
            overflow-y: auto;
            max-height: 90vh;
            background: white;
        }

        .form-header {
            margin-bottom: 30px;
        }

        .form-header h2 {
            font-size: 28px;
            color: #f59e0b;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .form-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .error-message {
            background: #fee;
            color: #c53030;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #c53030;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .required {
            color: #e53e3e;
            margin-left: 2px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.2s ease;
            font-family: inherit;
            background: white;
            color: #374151;
        }

        .form-group input::placeholder,
        .form-group textarea::placeholder {
            color: #9ca3af;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-group select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            padding-right: 40px;
        }

        .helper-text {
            font-size: 12px;
            color: #6b7280;
            margin-top: 6px;
            display: block;
        }

        .password-wrapper {
            display: flex;
            gap: 12px;
        }

        .password-wrapper input {
            flex: 1;
        }

        .show-password-btn {
            background: #fbbf24;
            color: #78350f;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .show-password-btn:hover {
            background: #f59e0b;
        }

        .submit-btn {
            width: 100%;
            padding: 14px 24px;
            background: linear-gradient(90deg, #f97316 0%, #f59e0b 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(245, 158, 11, 0.3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .back-link {
            text-align: center;
            margin-top: 16px;
        }

        .back-link a {
            color: #f59e0b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .back-link a:hover {
            color: #d97706;
        }

        @media (max-width: 1024px) {
            .main-container {
                grid-template-columns: 400px 1fr;
            }

            .left-section {
                padding: 60px 35px;
            }

            .right-section {
                padding: 50px 40px;
            }
        }

        @media (max-width: 968px) {
            .main-container {
                grid-template-columns: 1fr;
                max-width: 600px;
            }

            .left-section {
                padding: 40px 30px;
            }

            .left-content h1 {
                font-size: 36px;
            }

            .left-content>p {
                font-size: 15px;
                margin-bottom: 30px;
            }

            .features-list li {
                font-size: 15px;
                padding: 10px 0;
            }

            .right-section {
                padding: 40px 30px;
            }

            .form-header h2 {
                font-size: 24px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            body {
                padding: 0;
            }

            .main-container {
                border-radius: 0;
                min-height: 100vh;
            }

            .left-section {
                padding: 30px 20px;
            }

            .left-content h1 {
                font-size: 32px;
            }

            .left-content>p {
                font-size: 14px;
            }

            .right-section {
                padding: 30px 20px;
                max-height: none;
            }

            .form-header h2 {
                font-size: 22px;
            }

            .form-group input,
            .form-group select,
            .form-group textarea {
                font-size: 16px;
            }

            .password-wrapper {
                flex-direction: column;
                gap: 10px;
            }

            .show-password-btn {
                width: 100%;
                padding: 12px;
            }

            .submit-btn {
                font-size: 15px;
            }
        }

        @media (max-width: 480px) {
            .left-section {
                padding: 25px 15px;
            }

            .left-content h1 {
                font-size: 28px;
            }

            .right-section {
                padding: 25px 15px;
            }

            .form-header {
                margin-bottom: 25px;
            }

            .form-group {
                margin-bottom: 16px;
            }

            .form-row {
                margin-bottom: 16px;
                gap: 16px;
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="left-section">
            <div class="left-content">
                <h1>Join OnCall</h1>
                <i>Select this option if you are professional wan to showcase your skills and connecting with employers.</i>
                <ul class="features-list">
                    <li>Find local opportunities</li>
                    <li>Highlight your expertise</li>
                    <li>Connect with clients directly</li>
                </ul>
            </div>
        </div>

        <div class="right-section">
            <div class="form-header">
                <h2>White Collar Worker Registration</h2>
                <p>For professionals, consultants, and office workers</p>
            </div>

            <div id="errorContainer"></div>

            <form method="POST" onsubmit="return validateForm()">
                <div class="form-group">
                    <label for="username">Full Name <span class="required">*</span></label>
                    <input type="text" id="username" name="username" placeholder="Enter your full name" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="phone_number">Phone Number <span class="required">*</span></label>
                        <input type="tel" id="phone_number" name="phone_number" placeholder="+63 912 345 6789" required>
                    </div>

                    <div class="form-group">
                        <label for="location">Municipality <span class="required">*</span></label>
                        <select id="location" name="location" required>
                            <option value="">-- Select Municipality --</option>
                            <option value="makati">Makati City</option>
                            <option value="manila">Manila</option>
                            <option value="quezon">Quezon City</option>
                            <option value="pasig">Pasig City</option>
                            <option value="taguig">Taguig City</option>
                            <option value="mandaluyong">Mandaluyong City</option>
                            <option value="bgc">BGC</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required>
                </div>

                <div class="form-group">
                    <label for="role_type">I am a <span class="required">*</span></label>
                    <select id="role_type" name="role_type" required>
                        <option value="">Select your role</option>
                        <option value="professional">Professional (Offering Services)</option>
                        <option value="employer">Employer (Hiring Services)</option>
                        <option value="both">Both</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="company_name">Company Name</label>
                        <input type="text" id="company_name" name="company_name" placeholder="Your company">
                    </div>

                    <div class="form-group">
                        <label for="job_title">Job Title</label>
                        <input type="text" id="job_title" name="job_title" placeholder="e.g. Project Manager">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="industry">Industry</label>
                        <input type="text" id="industry" name="industry" placeholder="e.g. IT, Finance, Marketing">
                    </div>

                    <div class="form-group">
                        <label for="experience_level">Experience Level</label>
                        <select id="experience_level" name="experience_level">
                            <option value="">Select experience</option>
                            <option value="entry">Entry Level (0-2 years)</option>
                            <option value="mid">Mid Level (3-5 years)</option>
                            <option value="senior">Senior (6-10 years)</option>
                            <option value="executive">Executive (10+ years)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="skills">Professional Skills <span class="required">*</span></label>
                    <textarea id="skills" name="skills" placeholder="e.g., Project Management, Data Analysis, Business Strategy, Marketing" required></textarea>
                    <span class="helper-text">List your main skills and expertise</span>
                </div>

                <div class="form-group">
                    <label for="password">Password <span class="required">*</span></label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" placeholder="Create a strong password" required>
                        <button type="button" class="show-password-btn" onclick="togglePassword()">Show</button>
                    </div>
                </div>

                <button type="submit" name="register" class="submit-btn">Register</button>

                <div class="back-link">
                    <a href="registerMain.php">← Back</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById('password');
            const button = event.target;

            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                button.textContent = 'Hide';
            } else {
                passwordField.type = 'password';
                button.textContent = 'Show';
            }
        }

        function validateForm() {
            const password = document.getElementById('password').value;
            const errorContainer = document.getElementById('errorContainer');

            if (password.length < 8) {
                errorContainer.innerHTML = '<div class="error-message">Password must be at least 8 characters long.</div>';
                return false;
            }

            return true;
        }

        const urlParams = new URLSearchParams(window.location.search);
        const error = urlParams.get('error');
        if (error) {
            document.getElementById('errorContainer').innerHTML =
                '<div class="error-message">' + decodeURIComponent(error) + '</div>';
        }
    </script>
    <script>
        // ✅ Show terms as checked if they agreed on main page
        document.addEventListener('DOMContentLoaded', function() {
            const termsCheckbox = document.getElementById('terms');

            if (termsCheckbox && sessionStorage.getItem('termsAccepted') === 'true') {
                termsCheckbox.checked = true;
            }

            // Save state when they check/uncheck
            if (termsCheckbox) {
                termsCheckbox.addEventListener('change', function() {
                    if (this.checked) {
                        sessionStorage.setItem('termsAccepted', 'true');
                    } else {
                        sessionStorage.removeItem('termsAccepted');
                    }
                });
            }

            // Clear on successful registration
            const form = document.querySelector('form');
            if (form) {
                form.addEventListener('submit', function() {
                    if (form.checkValidity()) {
                        setTimeout(() => sessionStorage.removeItem('termsAccepted'), 100);
                    }
                });
            }
        });
    </script>
</body>

</html>