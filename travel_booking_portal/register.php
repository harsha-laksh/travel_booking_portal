<?php
// register.php - User Registration Form & Backend
session_start();
require_once 'db_connect.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $passport_number = trim($_POST['passport_number']);
    $dob = $_POST['dob'];
    $address = trim($_POST['address']);
    $wallet_balance = floatval($_POST['wallet_balance']);
    $travel_preference = $_POST['travel_preference'];
    $travel_type = isset($_POST['travel_type']) ? implode(',', $_POST['travel_type']) : '';
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Insert into DB
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, phone, passport_number, dob, address, wallet_balance, travel_preference, travel_type, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    try {
        $stmt->execute([$full_name, $email, $phone, $passport_number, $dob, $address, $wallet_balance, $travel_preference, $travel_type, $password]);
        $_SESSION['success'] = "Registration successful! Please login.";
        header('Location: login.php');
        exit;
    } catch (PDOException $e) {
        $error = "Registration failed: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Travel Booking Portal</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/scripts.js"></script>
</head>
<body>
<div class="container">
    <h2>Registration Form</h2>
    <?php if (isset($error)) echo '<p class="error">'.$error.'</p>'; ?>
    <form id="registerForm" method="POST" action="">
        <input type="text" name="full_name" placeholder="Full Name" required><br>
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="text" name="phone" placeholder="Phone Number" required><br>
        <input type="text" name="passport_number" placeholder="Passport Number" required maxlength="20"><br>
        <input type="date" name="dob" required><br>
        <input type="text" name="address" placeholder="Address" required><br>
        <input type="number" name="wallet_balance" placeholder="Initial Wallet Balance (₹)" step="0.01" required><br>
        <select name="travel_preference" required>
            <option value="">Travel Preference</option>
            <option value="Budget">Budget</option>
            <option value="Standard">Standard</option>
            <option value="Luxury">Luxury</option>
            <option value="Premium">Premium</option>
        </select><br>
        <label>Travel Type:</label><br>
        <input type="checkbox" name="travel_type[]" value="Domestic"> Domestic
        <input type="checkbox" name="travel_type[]" value="International"> International
        <input type="checkbox" name="travel_type[]" value="Adventure"> Adventure
        <input type="checkbox" name="travel_type[]" value="Relaxation"> Relaxation<br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit" class="btn">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
