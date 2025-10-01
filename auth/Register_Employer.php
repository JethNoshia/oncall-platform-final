<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
  $username = $_POST['company_email'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'employer')");
  $stmt->bind_param("ss", $username, $password);
  $stmt->execute();
  $user_id = $stmt->insert_id;

  $stmt2 = $conn->prepare("INSERT INTO companies (user_id, company_name, email, phone, address, contact_person, contact_position, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt2->bind_param("isssssss", $user_id, $_POST['company_name'], $_POST['company_email'], $_POST['company_phone'], $_POST['company_address'], $_POST['contact_person'], $_POST['contact_position'], $_POST['company_description']);
  $stmt2->execute();

  $success = "✅ Company registration successful! Redirecting to login page...";
  $redirect = true;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Company Registration - OnCall</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Segoe UI", Arial, sans-serif;
    }

    body {
      background: #fffbea;
      color: #333;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
      background: #ffffff;
      background-image: radial-gradient(#fbbf24 0.5px, transparent 0.5px),
        radial-gradient(#fbbf24 0.5px, #ffffff 0.5px);
      background-size: 20px 20px;
      background-position: 0 0, 10px 10px;
    }

    .main-container {
      display: flex;
      width: 95%;
      max-width: 1200px;
      background: #ffffff;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
    }

    .left-section {
      flex: 1;
      background: linear-gradient(135deg, #fbbf24, #f59e0b);
      color: #000;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 2.5rem;
    }

    .left-content {
      max-width: 400px;
    }

    .left-content h1 {
      font-size: 2.3rem;
      margin-bottom: 1rem;
      color: #fff;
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
      margin-bottom: 0.8rem;
      font-size: 1rem;
      font-weight: 500;
      color: #fff;
      position: relative;
      padding-left: 20px;
    }

    .features-list li::before {
      content: "✔";
      position: absolute;
      left: 0;
      color: #fff;
      font-weight: bold;
    }

    .right-section {
      flex: 1.2;
      padding: 3rem;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #fffdf5;
    }

    .registration-form {
      width: 100%;
      max-width: 500px;
    }

    .form-header {
      margin-bottom: 1.5rem;
      text-align: center;
    }

    .form-header h2 {
      font-size: 1.8rem;
      color: #e09f05;
      margin-bottom: 0.5rem;
    }

    .form-header p {
      font-size: 1rem;
      color: #555;
    }

    .form-group {
      margin-bottom: 1.2rem;
    }

    .form-group label {
      display: block;
      margin-bottom: 0.4rem;
      font-weight: 600;
      font-size: 0.95rem;
    }

    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 0.7rem 0.9rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 0.95rem;
      background: #fff;
    }

    textarea {
      resize: vertical;
    }

    .password-input-group {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .password-toggle {
      background: #fbbf24;
      border: none;
      color: black;
      padding: 0.5rem 0.8rem;
      border-radius: 6px;
      cursor: pointer;
      font-size: 0.8rem;
      font-weight: 600;
    }

    .submit-btn {
      width: 100%;
      background: #f59e0b;
      color: white;
      border: none;
      padding: 1rem;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .submit-btn:hover {
      background: #d97706;
    }

    .right-section p {
      margin-top: 1rem;
      text-align: center;
    }

    .right-section a {
      color: #e09f05;
      text-decoration: none;
    }

    .right-section a:hover {
      text-decoration: underline;
    }

    @media (max-width: 900px) {
      .main-container {
        flex-direction: column;
      }

      .left-section {
        min-height: 200px;
        text-align: center;
      }
    }
  </style>
</head>

<body>
  <div class="main-container">
    <div class="left-section">
      <div class="left-content">
        <h1>Join OnCall</h1>
        <i>Select this option if you are a company or a business owner looking to hire professional workers.</i>
        <ul class="features-list">
          <li>Post job vacancies easily</li>
          <li>Hire Talent. Grow Your Company.</li>
          <li>Build your employer reputation</li>
        </ul>
      </div>
    </div>
    <div class="right-section">
      <form method="POST" action="../api/company_register.php" class="registration-form">
        <div class="form-header">
          <h2>Company Registration</h2>
          <p>Register your company to post jobs and hire talent</p>
        </div>
        <div class="form-group">
          <label for="company_name">Company Name *</label>
          <input type="text" id="company_name" name="company_name" required>
        </div>
        <div class="form-group">
          <label for="company_email">Company Email *</label>
          <input type="email" id="company_email" name="company_email" required>
        </div>
        <div class="form-group">
          <label for="company_phone">Company Contact *</label>
          <input type="tel" id="company_phone" name="company_phone" required>
        </div>
        <div class="form-group">
          <label for="company_address">Company Location *</label>
          <input type="text" id="company_address" name="company_address" required>
        </div>
        <div class="form-group">
          <label for="contact_person">HR/Contact Person *</label>
          <input type="text" id="contact_person" name="contact_person" required>
        </div>
        <div class="form-group">
          <label for="contact_position">Position *</label>
          <input type="text" id="contact_position" name="contact_position" required>
        </div>
        <div class="form-group">
          <label for="company_description">Company Description *</label>
          <textarea id="company_description" name="company_description" rows="3" required></textarea>
        </div>
        <div class="form-group">
          <label for="password">Password *</label>
          <div class="password-input-group">
            <input type="password" id="password" name="password" required>
            <button type="button" class="password-toggle" onclick="togglePassword('password', this)">Show</button>
          </div>
        </div>
        <div class="form-group">
          <label for="confirm_password">Confirm Password *</label>
          <div class="password-input-group">
            <input type="password" id="confirm_password" name="confirm_password" required>
            <button type="button" class="password-toggle" onclick="togglePassword('confirm_password', this)">Show</button>
          </div>
        </div>
        <button type="submit" class="submit-btn">Register Company Account</button>
        <p><a href="registerMain.php">← Back</a></p>
      </form>
    </div>
  </div>
  <script>
    function togglePassword(id, btn) {
      const input = document.getElementById(id);
      if (input.type === "password") {
        input.type = "text";
        btn.textContent = "Hide";
      } else {
        input.type = "password";
        btn.textContent = "Show";
      }
    }
  </script>
  <?php if (!empty($success)): ?>
    <div id="successOverlay" style="
  position:fixed;
  top:0;
  left:0;
  width:100%;
  height:100%;
  display:flex;
  justify-content:center;
  align-items:center;
  background:rgba(255,255,255,0.95);
  color:#16a34a;
  font-size:1.5rem;
  font-weight:bold;
  z-index:1000;
  text-align:center;
  padding:2rem;
">
      <?php echo $success; ?>
    </div>

    <script>
      setTimeout(() => {
        window.location.href = 'login.php';
      }, 3000);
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
  <?php endif; ?>

</body>

</html>