<?php
// profile.php - User Dashboard/Profile
session_start();
require_once 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
if (!$user) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Travel Booking Portal</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<div class="navbar">Travel Booking Portal</div>
<div class="container">
    <h2>Your Profile</h2>
    <div class="profile-card">
        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user['full_name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
        <p><strong>Passport Number:</strong> <?php echo htmlspecialchars($user['passport_number']); ?></p>
        <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($user['dob']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($user['address']); ?></p>
        <p><strong>Wallet Balance:</strong> ₹<?php echo htmlspecialchars($user['wallet_balance']); ?></p>
        <p><strong>Travel Preference:</strong> <?php echo htmlspecialchars($user['travel_preference']); ?></p>
        <p><strong>Travel Type:</strong> <?php echo htmlspecialchars($user['travel_type']); ?></p>
    </div>
    <a href="logout.php" class="btn">Logout</a>
</div>
</body>
</html>
