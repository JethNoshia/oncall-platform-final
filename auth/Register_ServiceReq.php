<?php

session_start();
include "db.php";

$errors = [];
$success = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $fullname     = trim($_POST['full_name']);
    $email        = trim($_POST['email']);
    $phone        = trim($_POST['phone']);
    $municipality = trim($_POST['municipality']);
    $password     = $_POST['password'];

    if (empty($fullname)) $errors[] = "Full Name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (empty($phone)) $errors[] = "Phone number is required";
    if (empty($municipality)) $errors[] = "Municipality is required";
    if (empty($password)) $errors[] = "Password is required";

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

      
       $stmt = $conn->prepare("INSERT INTO users (username, `password`, role) VALUES (?, ?, 'service_requester')");

        if (!$stmt) {
            die("Prepare failed (users): " . $conn->error);
        }
        $stmt->bind_param("ss", $email, $hashed_password);

        if ($stmt->execute()) {
            $user_id = $stmt->insert_id;

           
            $stmt2 = $conn->prepare("INSERT INTO service_requesters (user_id, full_name, email, phone, municipality) VALUES (?, ?, ?, ?, ?)");
            if (!$stmt2) {
                die("Prepare failed (service_requesters): " . $conn->error);
            }
            $stmt2->bind_param("issss", $user_id, $fullname, $email, $phone, $municipality);

            if ($stmt2->execute()) {
                $success = "✅ Registration successful! Redirecting to login...";
            } else {
                $errors[] = "Failed to save service requester info: " . $stmt2->error;
            }
        } else {
            $errors[] = "Failed to register user: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Service Requester Registration</title>
<style>

* { margin: 0; padding: 0; box-sizing: border-box; font-family: "Segoe UI", Arial, sans-serif; }
body {
    background: #fffbea;
    background-image: radial-gradient(#fbbf24 0.5px, transparent 0.5px),
                      radial-gradient(#fbbf24 0.5px, #ffffff 0.5px);
    background-size: 20px 20px;
    background-position: 0 0, 10px 10px;
    display: flex; justify-content: center; align-items: center;
    min-height: 100vh; padding: 20px;
}


.main-container {
    display: flex; width: 95%; max-width: 1100px;
    background: #ffffff; border-radius: 16px; overflow: hidden;
    box-shadow: 0 8px 24px rgba(0,0,0,0.15);
}


.left-section {
    flex: 1; background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: #fff; display: flex; justify-content: center; align-items: center;
    padding: 3rem; text-align: left;
}
.left-content { max-width: 400px; }
.left-section h1 { font-size: 2.4rem; margin-bottom: 1rem; font-weight: bold; }
.left-section p { font-size: 1.1rem; margin-bottom: 1.5rem; line-height: 1.6; }
.left-section i { font-size: 1.3rem; display: block; margin-bottom: 2rem; font-style: italic; }
.features-list { list-style: none; }
.features-list li { margin-bottom: 1rem; font-size: 1rem; font-weight: 500; position: relative; padding-left: 25px; }
.features-list li::before { content: "✔"; position: absolute; left: 0; color: #fff; font-weight: bold; }


.right-section { flex: 1.2; padding: 3rem; display: flex; align-items: center; justify-content: center; background: #fffdf5; }
.registration-form {
    width: 100%; max-width: 480px; padding: 2rem; background: #ffffff;
    border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.form-header { margin-bottom: 1.5rem; text-align: center; }
.form-header h2 { font-size: 1.8rem; color: #e09f05; margin-bottom: 0.5rem; }
.form-header p { font-size: 1rem; color: #555; }
.form-group { margin-bottom: 1.2rem; }
.form-group label { display: block; margin-bottom: 0.4rem; font-weight: 600; font-size: 0.95rem; }
.form-group input, .form-group select { width: 100%; padding: 0.75rem 1rem; border: 1px solid #ccc; border-radius: 8px; font-size: 0.95rem; background: #fff; }
.password-input-group { display: flex; align-items: center; gap: 0.5rem; }
.password-toggle { background: #fbbf24; border: none; color: black; padding: 0.5rem 0.8rem; border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: 600; }
.submit-btn { width: 100%; background: #f59e0b; color: white; border: none; padding: 1rem; border-radius: 8px; font-size: 1rem; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 1rem; }
.submit-btn:hover { background: #d97706; }
.back-link { text-align: center; margin-top: 1rem; }
.back-link a { color: #f59e0b; text-decoration: none; font-weight: 600; transition: color 0.3s; }
.back-link a:hover { color: #d97706; text-decoration: underline; }

/* Error and Success Messages */
.error-box {
    background: #fee2e2;
    border: 1px solid #ef4444;
    color: #991b1b;
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
}
.error-box p { margin-bottom: 0.5rem; }
.error-box p:last-child { margin-bottom: 0; }

.success-box {
    background: #d1fae5;
    border: 1px solid #10b981;
    color: #065f46;
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 1rem;
    font-weight: 600;
}

@media (max-width: 900px) { .main-container { flex-direction: column; } .left-section { min-height: 200px; text-align: center; } .left-content { max-width: 100%; } }
</style>
</head>
<body>
<div class="main-container">
    <div class="left-section">
        <div class="left-content">
            <h1>Join OnCall</h1>
            <i>Select this if you are looking skilled workers.</i>
            <ul class="features-list">
                <li>Post service requests</li>
                <li>Find skilled workers</li>
                <li>Manage your projects</li>
            </ul>
        </div>
    </div>

    <div class="right-section">
        <form method="POST" class="registration-form">
            <?php if(!empty($errors)): ?>
                <div class="error-box">
                    <?php foreach($errors as $e) echo "<p>$e</p>"; ?>
                </div>
            <?php endif; ?>

            <?php if($success): ?>
                <div class="success-box">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <div class="form-header">
                <h2>Service Requester Registration</h2>
                <p>For clients or individuals who need services</p>
            </div>

            <div class="form-group">
                <label for="sr_name">Full Name *</label>
                <input type="text" id="sr_name" name="full_name" required placeholder="Enter your full name">
            </div>

            <div class="form-group">
                <label for="sr_email">Email Address *</label>
                <input type="email" id="sr_email" name="email" required placeholder="Enter your email">
            </div>

            <div class="form-group">
                <label for="sr_phone">Phone Number *</label>
                <input type="tel" id="sr_phone" name="phone" required placeholder="+63 912 345 6789">
            </div>

            <div class="form-group">
                <label for="location">Municipality *</label>
                <select id="location" name="municipality" required>
                    <option value="">-- Select Municipality --</option>
                    <option value="Barcelona">Barcelona, Sorsogon</option>
                    <option value="Bulan">Bulan, Sorsogon</option>
                    <option value="Bulusan">Bulusan, Sorsogon</option>
                    <option value="Casiguran">Casiguran, Sorsogon</option>
                    <option value="Castilla">Castilla, Sorsogon</option>
                    <option value="Donsol">Donsol, Sorsogon</option>
                    <option value="Gubat">Gubat, Sorsogon</option>
                    <option value="Irosin">Irosin, Sorsogon</option>
                    <option value="Juban">Juban, Sorsogon</option>
                    <option value="Magallanes">Magallanes, Sorsogon</option>
                    <option value="Matnog">Matnog, Sorsogon</option>
                    <option value="Pilar">Pilar, Sorsogon</option>
                    <option value="Prieto Diaz">Prieto Diaz, Sorsogon</option>
                    <option value="Santa Magdalena">Santa Magdalena, Sorsogon</option>
                    <option value="Sorsogon City">Sorsogon City, Sorsogon</option>
                </select>
            </div>

            <div class="form-group">
                <label for="sr_password">Password *</label>
                <div class="password-input-group">
                    <input type="password" id="sr_password" name="password" required placeholder="Create a strong password">
                    <button type="button" class="password-toggle" data-target="sr_password">Show</button>
                </div>
            </div>

            <button type="submit" class="submit-btn">Create Account</button>

            <div class="back-link">
                <a href="registerMain.php">← Back</a>
            </div>
        </form>
    </div>
</div>

<script>
document.querySelectorAll(".password-toggle").forEach(btn => {
    btn.addEventListener("click", () => {
        const input = document.getElementById(btn.getAttribute("data-target"));
        if(input.type === "password"){
            input.type = "text"; btn.textContent = "Hide";
        } else { input.type = "password"; btn.textContent = "Show"; }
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
  text-align:center;
  padding:2rem;
">
  <?php echo $success; ?>
</div>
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
<script>
  setTimeout(() => {
    window.location.href = 'login.php';
  }, 3000);
</script>
<?php endif; ?>
</body>
</html>