<?php
include "db.php";
session_start();

if (!isset($_SESSION['payment_user_id']) || !isset($_SESSION['payment_reference'])) {
    header("Location: register_whitecollar.php");
    exit;
}

$user_id = $_SESSION['payment_user_id'];
$reference = $_SESSION['payment_reference'];
$amount = 1500;

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['confirm_payment'])) {
    // Update payment status
    $stmt = $conn->prepare("UPDATE payments SET status='completed' WHERE user_id=? AND reference_number=?");
    $stmt->bind_param("is", $user_id, $reference);
    $stmt->execute();

    // Activate user account
    $stmt2 = $conn->prepare("UPDATE users SET active=1 WHERE user_id=?");
    $stmt2->bind_param("i", $user_id);
    $stmt2->execute();

    unset($_SESSION['payment_user_id']);
    unset($_SESSION['payment_reference']);
    $success = true;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>White Collar Payment - OnCall</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .payment-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            overflow: hidden;
        }

        .payment-header {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .payment-header h2 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .payment-header p {
            font-size: 15px;
            opacity: 0.95;
        }

        .payment-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
        }

        .payment-content {
            padding: 40px 35px;
        }

        .payment-amount-display {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-radius: 16px;
            margin-bottom: 30px;
        }

        .amount-large {
            font-size: 48px;
            font-weight: 800;
            color: #f59e0b;
            margin-bottom: 8px;
        }

        .amount-description {
            font-size: 14px;
            color: #92400e;
            font-weight: 500;
        }

        .gcash-section {
            background: #f9fafb;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .gcash-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e5e7eb;
        }

        .gcash-logo {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #007dff 0%, #0061c8 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: 800;
        }

        .gcash-info h4 {
            font-size: 18px;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .gcash-info small {
            color: #6b7280;
            font-size: 13px;
        }

        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 25px;
        }

        .payment-method {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px;
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .payment-method:hover {
            border-color: #f59e0b;
            background: #fffbeb;
        }

        .payment-method.selected {
            border-color: #f59e0b;
            background: #fffbeb;
        }

        .payment-method input[type="radio"] {
            margin-top: 2px;
            cursor: pointer;
            width: 18px;
            height: 18px;
            accent-color: #f59e0b;
        }

        .method-content {
            flex: 1;
        }

        .method-content strong {
            font-size: 15px;
            color: #1f2937;
        }

        .method-content small {
            color: #6b7280;
            font-size: 13px;
        }

        .payment-option {
            transition: all 0.3s ease;
        }

        .payment-option.hidden {
            display: none;
        }

        .qr-code-container {
            text-align: center;
            padding: 25px;
            background: white;
            border-radius: 12px;
        }

        .qr-image {
            width: 220px;
            height: 220px;
            margin: 0 auto 20px;
            border-radius: 12px;
            display: block;
            object-fit: cover;
            border: 3px solid #e5e7eb;
        }

        .qr-placeholder {
            width: 220px;
            height: 220px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #e5e7eb 0%, #d1d5db 100%);
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: #6b7280;
            border: 3px dashed #9ca3af;
        }

        .qr-placeholder small {
            font-size: 12px;
            margin-top: 8px;
        }

        .qr-instruction {
            font-size: 14px;
            color: #374151;
            margin: 0;
        }

        .reference-info {
            text-align: center;
            padding: 25px;
            background: white;
            border-radius: 12px;
        }

        .reference-info p {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 12px;
        }

        .gcash-number {
            font-size: 32px;
            font-weight: 800;
            color: #f59e0b;
            margin: 15px 0;
            letter-spacing: 2px;
        }

        .ref-code {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #e5e7eb;
        }

        .ref-code small {
            font-size: 13px;
            color: #6b7280;
        }

        .ref-code span {
            font-weight: 700;
            color: #f59e0b;
        }

        .payment-details {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .detail-row:last-child {
            margin-bottom: 0;
            padding-top: 16px;
            border-top: 2px dashed #f59e0b;
        }

        .detail-label {
            font-size: 14px;
            color: #78350f;
            font-weight: 600;
        }

        .detail-value {
            font-size: 16px;
            color: #92400e;
            font-weight: 700;
        }

        .detail-value.amount {
            font-size: 24px;
            color: #f59e0b;
        }

        .instructions {
            background: #f3f4f6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .instructions h3 {
            font-size: 16px;
            color: #374151;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .instructions ol {
            margin-left: 20px;
            color: #6b7280;
            font-size: 14px;
            line-height: 1.8;
        }

        .instructions li {
            margin-bottom: 8px;
        }

        .confirm-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(90deg, #f97316 0%, #f59e0b 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .confirm-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4);
        }

        .confirm-btn:active {
            transform: translateY(0);
        }

        /* Success State */
        .success-container {
            text-align: center;
            padding: 50px 35px;
        }

        .success-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 50px;
            animation: scaleIn 0.5s ease-out;
        }

        @keyframes scaleIn {
            0% {
                transform: scale(0);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                transform: scale(1);
            }
        }

        .success-container h2 {
            font-size: 28px;
            color: #059669;
            margin-bottom: 12px;
            font-weight: 700;
        }

        .success-container p {
            font-size: 16px;
            color: #6b7280;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .login-btn {
            display: inline-block;
            padding: 14px 40px;
            background: linear-gradient(90deg, #f97316 0%, #f59e0b 100%);
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.4);
        }

        .footer-note {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 13px;
            color: #9ca3af;
        }

        @media (max-width: 640px) {
            body {
                padding: 0;
            }

            .payment-container {
                border-radius: 0;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .payment-header {
                padding: 30px 20px;
            }

            .payment-header h2 {
                font-size: 24px;
            }

            .payment-content,
            .success-container {
                padding: 30px 20px;
            }

            .payment-amount-display {
                padding: 25px 20px;
            }

            .amount-large {
                font-size: 36px;
            }

            .gcash-section {
                padding: 20px;
            }

            .gcash-header {
                gap: 12px;
            }

            .gcash-logo {
                width: 45px;
                height: 45px;
                font-size: 20px;
            }

            .gcash-info h4 {
                font-size: 16px;
            }

            .payment-method {
                padding: 14px;
            }

            .qr-image,
            .qr-placeholder {
                width: 180px;
                height: 180px;
            }

            .qr-placeholder {
                font-size: 28px;
            }

            .gcash-number {
                font-size: 24px;
            }

            .payment-details {
                padding: 20px;
            }

            .detail-value.amount {
                font-size: 20px;
            }

            .instructions {
                padding: 16px;
            }
        }
        
    </style>
</head>

<body>
    <div class="payment-container">
        <!-- Payment Pending State -->
        <div id="paymentPending" style="display: block;">
            <div class="payment-header">
                <div class="payment-icon">💳</div>
                <h2>Complete Your Registration</h2>
                <p>Pay the registration fee to activate your account</p>
            </div>

            <div class="payment-content">
                <div class="payment-amount-display">
                    <div class="amount-large">₱1500</div>
                    <div class="amount-description">One-time registration fee</div>
                </div>

                <div class="gcash-section">
                    <div class="gcash-header">
                        <div class="gcash-logo">G</div>
                        <div class="gcash-info">
                            <h4>Pay with GCash</h4>
                            <small>Secure and instant payment</small>
                        </div>
                    </div>

                    <div class="payment-methods">
                        <label class="payment-method selected">
                            <input type="radio" name="payment_method" value="gcash_qr" checked onchange="switchPaymentMethod('qr')">
                            <div class="method-content">
                                <strong>GCash QR Code</strong><br>
                                <small>Scan QR code with your GCash app</small>
                            </div>
                        </label>
                        <label class="payment-method">
                            <input type="radio" name="payment_method" value="gcash_number" onchange="switchPaymentMethod('number')">
                            <div class="method-content">
                                <strong>Send to GCash Number</strong><br>
                                <small>Transfer directly to our GCash number</small>
                            </div>
                        </label>
                    </div>

                    <div id="qrPayment" class="payment-option">
                        <div class="qr-code-container">
                            <!-- Replace placeholder with actual QR image -->
                            <img src="qrcode.jpg" alt="GCash QR Code" class="qr-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="qr-placeholder" style="display: none;">
                                📱
                                <small>QR Code Here</small>
                            </div>
                            <p class="qr-instruction"><strong>Scan this QR code with your GCash app</strong></p>
                        </div>
                    </div>
                    <div id="numberPayment" class="payment-option hidden">
                        <div class="reference-info">
                            <p>Send ₱1500 to GCash Number:</p>
                            <div class="gcash-number">09XX-XXX-XXXX</div>
                            <p class="ref-code"><small>Reference: REG-<span id="refNumber">001234</span></small></p>
                        </div>
                    </div>
                </div>

                <div class="payment-details">
                    <div class="detail-row">
                        <span class="detail-label">Reference Number:</span>
                        <span class="detail-value">REF-2024-001234</span>
                    </div>
                </div>

                <div class="instructions">
                    <h3>📋 Payment Instructions:</h3>
                    <ol>
                        <li>Choose your preferred payment method above</li>
                        <li>Complete the payment using GCash</li>
                        <li>Click the button below once payment is completed</li>
                        <li>Wait for confirmation (usually instant)</li>
                    </ol>
                </div>

                <button type="button" class="confirm-btn" onclick="showSuccess()">
                    I've Completed Payment
                </button>

                <div class="footer-note">
                    Need help? Contact our support team
                </div>
            </div>
        </div>

        <!-- Success State (Hidden by default) -->
        <div id="paymentSuccess" style="display: none;">
            <div class="payment-header">
                <div class="payment-icon">✓</div>
                <h2>Payment Processing</h2>
                <p>Please wait for confirmation</p>
            </div>

            <div class="success-container">
                <div class="success-icon">🎉</div>
                <h2>Payment Confirmed!</h2>
                <p>Your account is now active and ready to use. You can now log in and start connecting with professionals.</p>

                <a href="login.php" class="login-btn" onclick="goToLogin(); return false;">Go to Login</a>

                <div class="footer-note">
                    Welcome to OnCall! 🚀
                </div>
            </div>
        </div>
    </div>

    <script>
        // Payment method switcher
        function switchPaymentMethod(method) {
            const qrPayment = document.getElementById('qrPayment');
            const numberPayment = document.getElementById('numberPayment');
            const methods = document.querySelectorAll('.payment-method');

            methods.forEach(m => m.classList.remove('selected'));

            if (method === 'qr') {
                qrPayment.classList.remove('hidden');
                numberPayment.classList.add('hidden');
                methods[0].classList.add('selected');
            } else {
                qrPayment.classList.add('hidden');
                numberPayment.classList.remove('hidden');
                methods[1].classList.add('selected');
            }
        }

        // Show success state
        function showSuccess() {
            document.getElementById('paymentPending').style.display = 'none';
            document.getElementById('paymentSuccess').style.display = 'block';
        }

        // Generate random reference number
        document.addEventListener('DOMContentLoaded', function() {
            const refSpan = document.getElementById('refNumber');
            if (refSpan && refSpan.textContent === '001234') {
                refSpan.textContent = Math.random().toString(36).substring(2, 8).toUpperCase();
            }
        });
    </script>
</body>

</html>