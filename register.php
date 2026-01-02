<?php
session_start(); // keep session

$conn = new mysqli("localhost", "root", "", "bookbuddydb");
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

$message = "";

// Handle form submission
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $user_type = $_POST['user_type'] ?? 'normal';

    // Check if username exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE LOWER(username) = LOWER(?)");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $message = "Username already exists!";
    } else {
        // If premium user, save info in session and redirect to payment
        if ($user_type == 'premium') {
            $_SESSION['temp_register'] = [
                'username' => $username,
                'password' => $password,
                'email' => $email,
                'phone' => $phone,
                'address' => $address,
                'user_type' => $user_type
            ];
            header("Location: register_payment.php");
            exit();
        }

        // Normal user registration
        $stmt = $conn->prepare("INSERT INTO users (username, password, email, phone, address, user_type, role) VALUES (?, ?, ?, ?, ?, ?, 'user')");
        $stmt->bind_param("ssssss", $username, $password, $email, $phone, $address, $user_type);
        if ($stmt->execute()) {
            $stmt->close();
            header("Location: register.php?success=1");
            exit();
        } else {
            $message = "Registration failed: " . $stmt->error;
        }
    }
    $stmt->close();
}

// Show success message
if (isset($_GET['success'])) {
    $message = "Registered successfully! Please login to continue.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
.error { color: red; font-size: 14px; margin-top: 4px; text-align: left; }
.success { color: green; font-weight: bold; margin-bottom: 10px; }
</style>
</head>
<body>
<div class="container">
<h2>REGISTER</h2>

<?php if($message) {
    $class = str_contains($message, 'successfully') ? 'success' : 'error';
    echo "<p class='$class'>$message</p>";
} ?>

<form name="registerForm" method="post" onsubmit="return validateForm()">
    <div class="form-group">
        <input type="text" name="username" placeholder=" " required>
        <label>Username</label>
        <i class="fa-solid fa-user"></i>
    </div>

    <div class="form-group">
        <input type="password" name="password" placeholder=" " required>
        <label>Password</label>
        <i class="fa-solid fa-lock"></i>
    </div>

    <div class="form-group">
        <input type="email" name="email" placeholder=" " required>
        <label>Email</label>
        <i class="fa-solid fa-envelope"></i>
    </div>

    <div class="form-group">
        <input type="text" name="phone" placeholder=" " required>
        <label>Phone</label>
        <i class="fa-solid fa-phone"></i>
    </div>

    <div class="form-group">
        <input type="text" name="address" placeholder=" " required>
        <label>Address</label>
        <i class="fa-solid fa-location-dot"></i>
    </div>

    <div class="user-type">
        <label><input type="radio" name="user_type" value="normal" checked><span>Normal User</span></label>
        <label><input type="radio" name="user_type" value="premium"><span>Premium User</span></label>
    </div>

    <input id="btn" type="submit" name="register" value="REGISTER">
    <p>Already have an account? <a href="login.php">Login here</a></p>
</form>
</div>

<script>
function validateForm() {
    const username = document.forms["registerForm"]["username"].value.trim();
    const password = document.forms["registerForm"]["password"].value;

    if (/\s{2,}/.test(username)) {
        alert("Username cannot contain double spaces!");
        return false;
    }
    if (!/^[a-zA-Z0-9_ ]{3,20}$/.test(username)) {
        alert("Username must be 3–20 characters (letters, numbers, and spaces allowed)!");
        return false;
    }
    if (password.length < 6) {
        alert("Password must be at least 6 characters!");
        return false;
    }
    return true;
}
</script>
</body>
</html>
