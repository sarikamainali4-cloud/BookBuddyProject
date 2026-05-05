<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "root", "", "bookbuddydb");
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

if (!isset($_SESSION['temp_register'])) {
    echo "<p style='color:red;text-align:center;margin-top:50px;'>No registration data found. Please register first.</p>";
    echo "<p style='text-align:center;'><a href='register.php'>Go to Register</a></p>";
    exit();
}

$success = false;

// Insert premium user after payment
function insertUser($conn, $data){
    $stmt = $conn->prepare(
        "INSERT INTO users
        (username, password, email, phone, address, user_type, subscription_status, role)
        VALUES (?, ?, ?, ?, ?, 'premium', 'active', 'user')"
    );
    $stmt->bind_param("sssss", $data['username'], $data['password'], $data['email'], $data['phone'], $data['address']);
    if (!$stmt->execute()) {
        die("Insert failed: " . $stmt->error);
    }
    $stmt->close();
}

// Stripe payment simulation
if (isset($_POST['stripe_pay'])) {
    // Here you would normally call Stripe API and confirm payment
    insertUser($conn, $_SESSION['temp_register']);
    unset($_SESSION['temp_register']);
    $success = true; // show success message
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Premium Subscription</title>
    <style>
    body { font-family: Arial; background: #eef1f5; }
    .card { width: 420px; margin: 80px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); text-align:center;}
    h2 { margin-bottom: 10px; }
    .price { font-size: 18px; margin-bottom: 20px; }
    .price strong { font-size: 22px; color: #28a745; }
    button { width: 100%; padding: 14px; margin-bottom: 10px; font-size: 16px; border: none; border-radius: 6px; cursor: pointer; }
    .stripe-btn { background: #6772e5; color: #fff; }
    .stripe-btn:hover { background: #5469d4; }
    .note { font-size: 12px; color: #777; margin-top: 10px; }
    .success { color: green; font-weight: bold; font-size: 16px; margin-bottom: 20px; }
    .login-btn { background: #28a745; color: #fff; margin-top: 10px; }
    .login-btn:hover { background: #218838; }
    </style>
</head>
<body>
<div class="card">

<?php if ($success): ?>
    <h2>Premium Registration Successful!</h2>
    <p class="success">You have been registered successfully! Please login to continue.</p>
    <a href="login.php"><button class="login-btn">Go to Login</button></a>
<?php else: ?>
    <h2>Premium Subscription</h2>
    <p class="price">Subscription Fee: <strong>₹2500 / year</strong></p>

    <form method="POST">
        <button type="submit" name="stripe_pay" class="stripe-btn">
            Pay & Complete Registration (Stripe)
        </button>
    </form>

    <p class="note">🔒 Secure payment • Simulated for demo</p>
<?php endif; ?>

</div>
</body>
</html>
