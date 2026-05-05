<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "root", "", "bookbuddydb");
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

$message = "";

if (isset($_POST['register'])) {

    $username  = trim($_POST['username']);
    $password  = $_POST['password'];
    $email     = trim($_POST['email']);
    $phone     = trim($_POST['phone']);
    $address   = trim($_POST['address']);
    $user_type = $_POST['user_type'] ?? 'normal';

    // Validation
    if ($username=="" || $password=="" || $email=="" || $phone=="" || $address=="") {
        $message = "All fields are required!";
    } elseif (preg_match('/\s{2,}/', $username)) {
        $message = "Username cannot contain double spaces!";
    } elseif (!preg_match('/^[A-Za-z ]{3,20}$/', $username)) {
        $message = "Username must contain alphabets only!";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters!";
    } elseif (!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/', $email)) {
        $message = "Email must be a valid @gmail.com address!";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $message = "Phone must be exactly 10 digits!";
    } elseif ($address == "") {
        $message = "Address is required!";
    } else {
        // Check username
        $stmt = $conn->prepare("SELECT id FROM users WHERE LOWER(username)=LOWER(?)");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        if ($result->num_rows > 0) {
            $message = "Username already exists!";
        } else {
            // Premium users → redirect to payment page
            if ($user_type == 'premium') {
                $_SESSION['temp_register'] = [
                    'username' => $username,
                    'password' => $password,
                    'email'    => $email,
                    'phone'    => $phone,
                    'address'  => $address,
                    'user_type'=> $user_type
                ];
                header("Location: register_payment.php");
                exit();
            }

            // Normal user → insert into DB
            $stmt = $conn->prepare(
                "INSERT INTO users (username, password, email, phone, address, user_type, role)
                 VALUES (?, ?, ?, ?, ?, ?, 'user')"
            );
            $stmt->bind_param("ssssss", $username, $password, $email, $phone, $address, $user_type);

            if ($stmt->execute()) {
                $message = "Registered successfully! Please login to continue.";
            } else {
                $message = "Registration failed! Error: ".$stmt->error;
            }
            $stmt->close();
        }
    }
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
.error { color:red; font-size:14px; margin-bottom:10px; }
.success { color:green; font-weight:bold; margin-bottom:10px; }
</style>
</head>
<body>
<div class="container">
<h2>REGISTER</h2>

<?php
if ($message) {
    $class = (strpos($message, 'successfully') !== false) ? 'success' : 'error';
    echo "<p class='$class'>$message</p>";
}
?>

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
        <label><input type="radio" name="user_type" value="normal" checked> Normal User</label>
        <label><input type="radio" name="user_type" value="premium"> Premium User</label>
    </div>

    <input id="btn" type="submit" name="register" value="REGISTER">
    <p>Already have an account? <a href="login.php">Login here</a></p>
</form>
</div>

<script>
function validateForm() {
    const f = document.forms["registerForm"];
    const username = f["username"].value.trim();
    const password = f["password"].value;
    const email    = f["email"].value.trim();
    const phone    = f["phone"].value.trim();
    const address  = f["address"].value.trim();

    if (!username || !password || !email || !phone || !address)
         { alert("All fields are required!"); return false; }
    if (!/^[A-Za-z ]{3,20}$/.test(username))
         { alert("Username must contain alphabets only!"); return false; }
    if (password.length < 6)
         { alert("Password must be at least 6 characters!"); return false; }
    if (!/^[a-zA-Z0-9._%+-]+@gmail\.com$/.test(email))
         { alert("Email must be a valid @gmail.com address!"); return false; }
    if (!/^[0-9]{10}$/.test(phone)) 
        { alert("Phone must be exactly 10 digits!"); return false; }
    if (address === "")
         { alert("Address is required!"); return false; }
    return true;
}
</script>
</body>
</html>
