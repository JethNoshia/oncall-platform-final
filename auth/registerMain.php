<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - OnCall</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #fffbeb 0%, #ffffffff 100%);
    }

    .container {
      max-width: 480px;
      width: 90%;
      background: rgba(255, 255, 255, 0.95);
      padding: 50px 40px;
      border-radius: 20px;
      text-align: center;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    .logo {
      width: 80px;
      height: 80px;
      margin: 0 auto 20px;
      background: linear-gradient(135deg, #f39c12, #f1c40f);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 32px;
      font-weight: bold;
    }

    h2 {
      margin-bottom: 15px;
      font-size: 28px;
      color: #2c3e50;
      font-weight: 600;
    }

    .subtitle {
      color: #7f8c8d;
      margin-bottom: 35px;
      font-size: 16px;
    }

    .role-btn {
      display: inline-block;
      width: auto;
      min-width: 220px;
      margin: 12px auto;
      padding: 14px 24px;
      font-size: 16px;
      background: linear-gradient(135deg, #f39c12, #f1c40f);
      color: #fff;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      transition: all 0.3s ease;
      text-decoration: none;
    }

    .role-btn:hover {
      transform: translateY(-2px);
      background: linear-gradient(135deg, #e67e22, #d68910);
    }

    .footer-text {
      margin-top: 25px;
      font-size: 14px;
      color: #2c3e50;
    }

    .footer-text a {
      text-decoration: none;
      font-weight: 600;
    }


    .back-link {
      display: inline-block;
      background: linear-gradient(135deg, #f39c12, #f1c40f);
      color: #fff;
      margin-top: 15px;
      padding: 6px 14px;
      border-radius: 8px;
      font-size: 14px;
      text-decoration: none;
    }


    .terms-section {
      margin-top: 20px;
      text-align: center;
      font-size: 14px;
      color: #2c3e50;
    }

    .terms-link {
      color: #f39c12;
      font-weight: bold;
      text-decoration: underline;
    }


    .warning {
      display: none;
      margin-top: 10px;
      font-size: 13px;
      color: red;
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="logo">OC</div>
    <h2>Join OnCall</h2>
    <p class="subtitle">Choose your role to get started with our professional platform</p>

    <a href="Register_ServiceReq.php" class="role-btn">Service Requester</a>
    <a href="Register_bluecollar.php" class="role-btn">Blue Collar Worker</a>
    <a href="Register_whitecollar.php" class="role-btn">White Collar Worker</a>
    <a href="Register_Employer.php" class="role-btn">Employer</a>

    <div class="terms-section">
      <label>
        <input type="checkbox" id="termsCheckbox">
        I agree to the
        <a href="terms.php" target="_blank" class="terms-link">Terms & Conditions</a>
      </label>
      <p class="warning" id="warningText">⚠ Please agree to the Terms & Conditions first</p>
    </div>

    <p class="footer-text">
      Already have an account? <a href="login.php">Sign in here</a>
    </p>
    <a href="../index.php" class="back-link">← Back to Home</a>
  </div>

  <script>
    // Replace the existing <script> section in registerMain.php with this:

    const termsCheckbox = document.getElementById('termsCheckbox');
    const roleButtons = document.querySelectorAll('.role-btn');
    const warningText = document.getElementById('warningText');

    // ✅ Restore checkbox state when page loads
    if (sessionStorage.getItem('termsAccepted') === 'true') {
      termsCheckbox.checked = true;
      warningText.style.display = "none";
    }

    // ✅ Save checkbox state when user checks/unchecks
    termsCheckbox.addEventListener('change', function() {
      if (this.checked) {
        sessionStorage.setItem('termsAccepted', 'true');
        warningText.style.display = "none";
      } else {
        sessionStorage.removeItem('termsAccepted');
      }
    });

    // ✅ Validate terms before allowing navigation
    roleButtons.forEach(btn => {
      btn.addEventListener('click', function(event) {
        if (!termsCheckbox.checked) {
          event.preventDefault();
          warningText.style.display = "block";
        } else {
          warningText.style.display = "none";
          // Keep the terms acceptance in session storage
          sessionStorage.setItem('termsAccepted', 'true');
        }
      });
    });

    // ✅ Clear terms when user goes to login page
    const loginLink = document.querySelector('a[href="login.php"]');
    if (loginLink) {
      loginLink.addEventListener('click', function() {
        sessionStorage.removeItem('termsAccepted');
      });
    }

    // ✅ Clear terms when user goes back to home
    const homeLink = document.querySelector('a[href="../index.php"]');
    if (homeLink) {
      homeLink.addEventListener('click', function() {
        sessionStorage.removeItem('termsAccepted');
      });
    }
  </script>
</body>

</html>