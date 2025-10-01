<?php
include "db.php";

$errors = [];
$success = "";
$redirect = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $full_name    = trim($_POST['name']);
  $phone        = trim($_POST['phone_number']);
  $municipality = trim($_POST['location']);
  $job_skills   = trim($_POST['job_skills']);
  $password     = password_hash($_POST['password'], PASSWORD_DEFAULT);

  // Use phone number as username
  $username = $phone;

  // ✅ Check if username (phone) already exists
  $check = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
  $check->bind_param("s", $username);
  $check->execute();
  $check->store_result();

  if ($check->num_rows > 0) {
    $errors[] = "This phone number is already registered.";
  } else {
    // ✅ Insert into users
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'blue_collar')");
    if (!$stmt) die("Prepare failed: " . $conn->error);
    $stmt->bind_param("ss", $username, $password);

    if ($stmt->execute()) {
      $user_id = $stmt->insert_id;

      // ✅ Insert into blue_collar_workers
      $stmt2 = $conn->prepare("INSERT INTO blue_collar_workers (user_id, full_name, phone, municipality, job_skills) VALUES (?, ?, ?, ?, ?)");
      if (!$stmt2) die("Prepare failed (workers): " . $conn->error);
      $stmt2->bind_param("issss", $user_id, $full_name, $phone, $municipality, $job_skills);
      $stmt2->execute();

      $success = "✅ Registration successful! Redirecting to login page...";
      $redirect = true;
    } else {
      $errors[] = "Failed to register. Please try again. (" . htmlspecialchars($conn->error) . ")";
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blue Collar Registration</title>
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
      font-family: Arial, sans-serif;
      background-image: radial-gradient(#fbbf24 0.5px, transparent 0.5px), radial-gradient(#fbbf24 0.5px, #ffffff 0.5px);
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
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 0.7rem 0.9rem;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 0.95rem;
      background: #fff;
    }

    .form-row {
      display: flex;
      gap: 1rem;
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

    @media (max-width:900px) {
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
        <i>Select this option if you are skilled person want to showcase you skills and connect with client.</i>
        <ul class="features-list">
          <li>Find local jobs</li>
          <li>Highlight your skills</li>
          <li>Connect with clients directly</li>
        </ul>
      </div>
    </div>

    <div class="right-section">
      <?php if (!empty($errors)): ?>
        <div style="color:red; margin-bottom:1rem;">
          <?php foreach ($errors as $e) echo "<p>$e</p>"; ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div style="color:green; margin-bottom:1rem;">
          <?php echo $success; ?>
        </div>
      <?php endif; ?>

      <form method="POST" class="registration-form">
        <input type="hidden" name="user_type" value="blue_collar">

        <div class="form-header">
          <h2>Blue Collar Worker Registration</h2>
          <p>For skilled trade workers, technicians, and manual laborers</p>
        </div>

        <div class="form-group">
          <label for="bc_name">Full Name *</label>
          <input type="text" id="bc_name" name="name" required placeholder="Enter your full name">
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="bc_phone">Phone Number *</label>
            <input type="tel" id="bc_phone" name="phone_number" required placeholder="+63 912 345 6789">
          </div>
          <div class="form-group">
            <label for="location">Municipality *</label>
            <select id="location" name="location" required>
              <option value="">-- Select Municipality --</option>
              <option value="Barcelona, Sorsogon">Barcelona, Sorsogon</option>
              <option value="Bulan, Sorsogon">Bulan, Sorsogon</option>
              <option value="Bulusan, Sorsogon">Bulusan, Sorsogon</option>
              <option value="Casiguran, Sorsogon">Casiguran, Sorsogon</option>
              <option value="Castilla, Sorsogon">Castilla, Sorsogon</option>
              <option value="Donsol, Sorsogon">Donsol, Sorsogon</option>
              <option value="Gubat, Sorsogon">Gubat, Sorsogon</option>
              <option value="Irosin, Sorsogon">Irosin, Sorsogon</option>
              <option value="Juban, Sorsogon">Juban, Sorsogon</option>
              <option value="Magallanes, Sorsogon">Magallanes, Sorsogon</option>
              <option value="Matnog, Sorsogon">Matnog, Sorsogon</option>
              <option value="Pilar, Sorsogon">Pilar, Sorsogon</option>
              <option value="Prieto Diaz, Sorsogon">Prieto Diaz, Sorsogon</option>
              <option value="Santa Magdalena, Sorsogon">Santa Magdalena, Sorsogon</option>
              <option value="Sorsogon City, Sorsogon">Sorsogon City, Sorsogon</option>
            </select>
          </div>
        </div>

        <div class="form-group">
          <label for="bc_skills">Job Skills *</label>
          <textarea id="bc_skills" name="job_skills" required rows="4" placeholder="e.g., Electrical work, Plumbing, Carpentry, Welding, Auto Repair"></textarea>
          <small>List your main skills and trades</small>
        </div>

        <div class="form-group">
          <label for="bc_password">Password *</label>
          <div class="password-input-group">
            <input type="password" id="bc_password" name="password" required placeholder="Create a strong password">
            <button type="button" class="password-toggle" data-target="bc_password">
              <span class="toggle-text">Show</span>
            </button>
          </div>
        </div>

        <button type="submit" class="submit-btn">Register</button>
        <p><a href="registerMain.php">← Back</a></p>
      </form>
    </div>
  </div>

  <script>
    document.querySelectorAll(".password-toggle").forEach(btn => {
      btn.addEventListener("click", () => {
        const targetId = btn.getAttribute("data-target");
        const input = document.getElementById(targetId);
        const text = btn.querySelector(".toggle-text");
        input.type = input.type === "password" ? "text" : "password";
        text.textContent = text.textContent === "Show" ? "Hide" : "Show";
      });
    });
  </script>

  <?php if ($success): ?>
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
">
      <?php echo $success; ?>
    </div>

    <script>
      setTimeout(() => {
        window.location.href = 'login.php';
      }, 3000);
    </script>
  <?php endif; ?>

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