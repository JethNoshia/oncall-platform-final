<?php 
include __DIR__ . "/../config/database.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['company_email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert into users
    $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'employer')");
    $stmt->execute([$username, $password]);
    $user_id = $pdo->lastInsertId();

    // Insert into companies
    $stmt2 = $pdo->prepare("INSERT INTO companies 
        (user_id, company_name, email, phone, address, contact_person, contact_position, description) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt2->execute([
        $user_id,
        $_POST['company_name'],
        $_POST['company_email'],
        $_POST['company_phone'],
        $_POST['company_address'],
        $_POST['contact_person'],
        $_POST['contact_position'],
        $_POST['company_description']
    ]);

    $success = "✅ Company registration successful! Redirecting to login page...";
    $redirect = true;
}
?>
