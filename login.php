<?php
session_start(); // start session

// Database connection
$conn = new mysqli("localhost", "root", "", "bookbuddydb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

if (isset($_POST['login'])) {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Case-insensitive username check
    $stmt = $conn->prepare("SELECT * FROM users WHERE LOWER(username) = LOWER(?)");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        // Plain password check
        if ($password === $user['password']) {

            // Common sessions
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['role'] = $user['role'];

            // Admin session
            if ($user['role'] === 'admin') {
                $_SESSION['admin_id'] = $user['id'];
            }

            // Remember Me
            if (isset($_POST['remember'])) {
                setcookie("user_auth", $user['username'], time() + (86400 * 30), "/");
            }

            // REDIRECT USING ABSOLUTE PATHS (no Not Found)
            if ($user['role'] === 'admin') {
                header("Location: http://localhost/BookBuddyproject/admin/admindashboard.php");
            } else {
                header("Location: http://localhost/BookBuddyproject/user/homepage.php");
            }
            exit();

        } else {
            $error = "Invalid password!";
        }

    } else {
        $error = "User not found!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
.error { color: red; font-size: 14px; margin-bottom: 10px; }
</style>
</head>

<body>
<div class="container">
    <h2>LOGIN</h2>

    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="post">

        <div class="form-group">
            <input type="text" name="username" required>
            <label>Username</label>
            <i class="fa-solid fa-user"></i>
        </div>

        <div class="form-group">
            <input type="password" name="password" required>
            <label>Password</label>
            <i class="fa-solid fa-lock"></i>
        </div>

        <div class="options">
            <label>
                <input type="checkbox" name="remember"> Remember Me
            </label>
        </div>

        <input type="submit" name="login" value="LOGIN" id="btn">

        <p>Don't have an account? <a href="register.php">Register here</a></p>

    </form>
</div>
</body>
</html>
