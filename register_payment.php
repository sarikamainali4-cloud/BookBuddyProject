<?php
session_start();
$conn = new mysqli("localhost", "root", "", "bookbuddydb");
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

if (!isset($_SESSION['temp_register'])) {
    header("Location: register.php");
    exit();
}

$temp = $_SESSION['temp_register'];
$amount = 1200; // premium subscription price

if (isset($_POST['pay'])) {
    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (username, password, email, phone, address, user_type, role) VALUES (?, ?, ?, ?, ?, ?, 'user')");
    $stmt->bind_param("ssssss", $temp['username'], $temp['password'], $temp['email'], $temp['phone'], $temp['address'], $temp['user_type']);
    $stmt->execute();
    $user_id = $stmt->insert_id;
    $stmt->close();

    // Insert subscription payment
    $start_time = date('Y-m-d H:i:s');
    $end_time = date('Y-m-d H:i:s', strtotime('+1 month'));
    $conn->query("INSERT INTO payments (user_id, method, status, amount, plan_type, start_time, end_time, created_at) 
                  VALUES ('$user_id', 'Khalti', 'Completed', '$amount', 'subscription', '$start_time', '$end_time', NOW())");

    unset($_SESSION['temp_register']);
    header("Location: login.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Premium Payment - BookBuddy</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script src="https://khalti.com/static/khalti-checkout.js"></script>
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #f5f5f5; /* simple light background */
}

.payment-container {
    max-width: 450px;
    margin: 100px auto;
    background: #fff; /* white card */
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    text-align: center;
    transition: 0.3s;
}

.payment-container:hover {
    transform: translateY(-3px);
}

.payment-container h2 {
    font-size: 26px;
    margin-bottom: 15px;
    color: #333;
}

.payment-container p {
    color: #555;
    font-size: 16px;
    margin-bottom: 30px;
}

.khalti-button {
    background: #6a11cb; /* purple button to match your system */
    color: #fff;
    border: none;
    padding: 15px 30px;
    font-size: 18px;
    border-radius: 50px;
    cursor: pointer;
    transition: 0.3s;
}

.khalti-button:hover {
    background: #2575fc; /* subtle hover effect */
    transform: scale(1.05);
}

.back-link {
    display: inline-block;
    margin-top: 25px;
    text-decoration: none;
    color: #6a11cb;
    font-weight: 500;
    transition: 0.3s;
}

.back-link:hover {
    color: #2575fc;
    text-decoration: underline;
}

@media (max-width: 500px) {
    .payment-container {
        margin: 50px 15px;
        padding: 30px 20px;
    }
    .khalti-button {
        width: 100%;
    }
}
</style>
</head>
<body>

<div class="payment-container">
    <h2>Premium Registration Payment</h2>
    <p>Pay <strong>Rs. <?php echo $amount; ?></strong> to activate your premium account and get unlimited access to all books.</p>

    <form method="post" id="khalti-form">
        <input type="hidden" name="pay" value="1">
        <button type="button" id="khalti-button" class="khalti-button"><i class="fa-solid fa-credit-card"></i> Pay with Khalti</button>
    </form>

    <a class="back-link" href="register.php"><i class="fa-solid fa-arrow-left"></i> Back to Register</a>
</div>

<script>
var config = {
    "publicKey": "test_public_key_yourkeyhere", // replace with your Khalti test/public key
    "productIdentity": "premium_subscription",
    "productName": "BookBuddy Premium",
    "productUrl": "http://localhost/BookBuddyproject/register_payment.php",
    "paymentPreference": ["KHALTI", "EBANKING", "MOBILE_BANKING", "CONNECT_IPS", "SCT"],
    "eventHandler": {
        onSuccess (payload) {
            document.getElementById('khalti-form').submit();
        },
        onError (error) {
            alert("Payment failed: " + JSON.stringify(error));
        },
        onClose () {
            console.log("Payment widget closed");
        }
    }
};

var checkout = new KhaltiCheckout(config);
document.getElementById("khalti-button").addEventListener("click", function () {
    checkout.show({amount: <?php echo $amount * 100; ?>}); // Khalti amount in paisa
});
</script>

</body>
</html>
