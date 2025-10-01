<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Page</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #fffaf0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }

    .payment-form {
      max-width: 480px;
      width: 100%;
      background: #ffffff;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .form-header {
      text-align: center;
      margin-bottom: 25px;
    }

    .form-header h2 {
      color: #ff9500;
      margin-bottom: 8px;
    }

    .form-header p {
      color: #6b7280;
      font-size: 0.95rem;
    }

    .submit-btn, .payment-btn {
      width: 100%;
      background: linear-gradient(135deg, #ffb800 0%, #ff9500 100%);
      color: white;
      border: none;
      padding: 14px;
      border-radius: 8px;
      font-size: 1.05rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
      margin-bottom: 15px;
    }

    .submit-btn:hover, .payment-btn:hover {
      background: linear-gradient(135deg, #ff9500 0%, #ff7b00 100%);
      transform: translateY(-2px);
    }

    small {
      color: #6b7280;
      font-size: 0.85rem;
    }

    .hidden {
      display: none;
    }

    .payment-amount {
      background: linear-gradient(135deg, #ffb800 0%, #ff9500 100%);
      color: white;
      padding: 15px;
      border-radius: 8px;
      text-align: center;
      margin-bottom: 20px;
    }

    .payment-amount .amount {
      font-size: 2rem;
      font-weight: 700;
    }

    .gcash-section {
      background: #fff;
      border: 2px solid #ff9500;
      border-radius: 12px;
      padding: 20px;
      margin-bottom: 20px;
    }

    .gcash-header {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
    }

    .gcash-logo {
      width: 40px;
      height: 40px;
      background: #ff9500;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      margin-right: 12px;
    }

    .payment-methods {
      display: grid;
      gap: 10px;
      margin-bottom: 20px;
    }

    .payment-method {
      border: 2px solid #e5e7eb;
      border-radius: 8px;
      padding: 15px;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
    }

    .payment-method:hover {
      border-color: #ff9500;
      background: #fff8e1;
    }

    .payment-method.selected {
      border-color: #ff9500;
      background: #fff8e1;
    }

    .payment-method input[type="radio"] {
      margin-right: 12px;
      width: auto;
    }

    .qr-code {
      text-align: center;
      padding: 20px;
      background: #fef9c3;
      border-radius: 8px;
      margin: 15px 0;
    }

    .qr-placeholder {
      width: 200px;
      height: 200px;
      background: #f3f4f6;
      border: 2px dashed #d1d5db;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 15px;
      color: #6b7280;
      font-size: 0.9rem;
    }

    .payment-instructions {
      background: #fff8e1;
      border: 1px solid #f59e0b;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
    }

    .payment-instructions h4 {
      color: #92400e;
      margin-bottom: 10px;
    }

    .reference-number {
      background: #fef9c3;
      border: 1px solid #f59e0b;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="payment-form">
    <div class="form-header">
      <h2>Complete Your Registration</h2>
      <p>Pay the registration fee to activate your account</p>
    </div>

    <div class="payment-amount">
      <div class="amount">₱1000</div>
      <div class="description">One-time registration fee</div>
    </div>

    <div class="gcash-section">
      <div class="gcash-header">
        <div class="gcash-logo">G</div>
        <div>
          <h4>Pay with GCash</h4>
          <small>Secure and instant payment</small>
        </div>
      </div>

      <div class="payment-methods">
        <label class="payment-method selected">
          <input type="radio" name="payment_method" value="gcash_qr" checked>
          <div>
            <strong>GCash QR Code</strong>
            <br><small>Scan QR code with your GCash app</small>
          </div>
        </label>
        
        <label class="payment-method">
          <input type="radio" name="payment_method" value="gcash_number">
          <div>
            <strong>Send to GCash Number</strong>
            <br><small>Transfer directly to our GCash number</small>
          </div>
        </label>
      </div>

      <div id="qrPayment" class="payment-option">
        <div class="qr-code">
          <div class="qr-placeholder">
            📱 GCash QR Code<br>
            <small>Demo QR Code</small>
          </div>
          <p><strong>Scan this QR code with your GCash app</strong></p>
        </div>
      </div>

      <div id="numberPayment" class="payment-option hidden">
        <div class="reference-number">
          <p>Send ₱299 to GCash Number:</p>
          <strong>09XX-XXX-XXXX</strong>
          <p><small>Reference: REG-<span id="refNumber"></span></small></p>
        </div>
      </div>

      <div class="payment-instructions">
        <h4>Payment Instructions:</h4>
        <ol>
          <li>Open your GCash app</li>
          <li>Scan the QR code or send to the number above</li>
          <li>Enter the amount: ₱299</li>
          <li>Complete the payment</li>
          <li>Click "I've Paid" button below</li>
        </ol>
      </div>
    </div>

    <button type="button" class="payment-btn" id="confirmPayment">I've Completed the Payment</button>
    <button type="button" class="payment-btn" style="background: #6b7280;" id="backToForm">← Back to Registration</button>
  </div>

  <!-- Success Message -->
      <div class="success-message hidden" id="successMessage">
        <h3>🎉 Registration Successful!</h3>
        <p>Your payment is being processed. You'll receive a confirmation SMS within 5-10 minutes.</p>
        <p><strong>Welcome to OnCall!</strong></p>
        <br>
        <button type="button" class="payment-btn" onclick="window.location.reload()">Register Another Account</button>
      </div>
    </div>
  </div>

  <script>
    // Generate reference number
    function generateRefNumber() {
      return Math.random().toString(36).substr(2, 8).toUpperCase();
    }

    // Password toggle functionality
    document.querySelectorAll(".password-toggle").forEach(btn => {
      btn.addEventListener("click", function() {
        const targetId = this.getAttribute("data-target");
        const passwordInput = document.getElementById(targetId);
        const toggleText = this.querySelector(".toggle-text");
        
        if (passwordInput.type === "password") {
          passwordInput.type = "text";
          toggleText.textContent = "Hide";
        } else {
          passwordInput.type = "password";
          toggleText.textContent = "Show";
        }
      });
    });

    // Payment method selection
    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
      radio.addEventListener('change', function() {
        // Update selected styling
        document.querySelectorAll('.payment-method').forEach(method => {
          method.classList.remove('selected');
        });
        this.closest('.payment-method').classList.add('selected');

        // Show/hide payment options
        if (this.value === 'gcash_qr') {
          document.getElementById('qrPayment').classList.remove('hidden');
          document.getElementById('numberPayment').classList.add('hidden');
        } else {
          document.getElementById('qrPayment').classList.add('hidden');
          document.getElementById('numberPayment').classList.remove('hidden');
        }
      });
    });

    // Form submission
    document.getElementById("blueCollarForm").addEventListener("submit", function(e) {
      e.preventDefault();
      
      // Validate form
      const name = document.getElementById("bc_name").value;
      const phone = document.getElementById("bc_phone").value;
      const location = document.getElementById("location").value;
      const skills = document.getElementById("bc_skills").value;
      const password = document.getElementById("bc_password").value;

      if (!name || !phone || !location || !skills || !password) {
        alert("Please fill in all required fields.");
        return;
      }

      // Generate reference number
      document.getElementById("refNumber").textContent = generateRefNumber();

      // Show payment form
      document.querySelector(".registration-form").classList.add("hidden");
      document.getElementById("paymentForm").classList.remove("hidden");
    });

    // Back to form
    document.getElementById("backToForm").addEventListener("click", function() {
      document.querySelector(".registration-form").classList.remove("hidden");
      document.getElementById("paymentForm").classList.add("hidden");
    });

    // Confirm payment
    document.getElementById("confirmPayment").addEventListener("click", function() {
      // Show success message
      document.getElementById("paymentForm").classList.add("hidden");
      document.getElementById("successMessage").classList.remove("hidden");
    });
  </script>
</body>
</html>
