<?php
session_start();     // yesley chai website lai  user/admin ko information remember garauxa while they browse

$conn = new mysqli("localhost", "root", "", "bookbuddydb");      //database sanga connect garxa
if ($conn->connect_error) {                                    //yadi connect xaina banne error show garxa
    die("Connection failed: " . $conn->connect_error);
}

$error = "";
if (isset($_POST['login'])) {                      //yesley chai username/password detail linxa when we click login button
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Case-sensitive xaina
    $stmt = $conn->prepare("SELECT * FROM users WHERE LOWER(username) = LOWER(?)");    //database ma user info khojxa
    $stmt->bind_param("s", $username);
    $stmt->execute(); 
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // ✅ Verify plain password only
        if ($password === $user['password']) {

            $_SESSION['user_id'] = $user['id'];   // ✅ ONLY FIX (ADDED LINE)

            $_SESSION['username'] = $user['username'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['role'] = $user['role'];  // store role

            // Remember Me (cookie)
            if (isset($_POST['remember'])) {
                setcookie("user_auth", $user['username'], time() + (86400 * 30), "/");
            }

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin/admindashboard.php");
            } else {
                header("Location: user/userdashboard.php");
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
/* Error and success messages */
.error {
    color: red;
    font-size: 14px;
    margin-bottom: 10px;
}
.success {
    color: green;
    font-size: 14px;
    margin-bottom: 10px;
}
</style>
</head>
<body>
<div class="container">
<h2>LOGIN</h2>

<?php if($error) echo "<p class='error'>$error</p>"; ?>

<form method="post">

    <!-- Username -->
    <div class="form-group">
        <input type="text" name="username" placeholder=" " required>
        <label>Username</label>
        <i class="fa-solid fa-user"></i>
    </div>

    <!-- Password -->
    <div class="form-group">
        <input type="password" name="password" placeholder=" " required>
        <label>Password</label>
        <i class="fa-solid fa-lock"></i>
    </div>

    <!-- Options: Remember Me -->
    <div class="options">
        <label class="custom-checkbox-container">
            Remember Me
            <input type="checkbox" name="remember">
            <span class="checkmark"></span>
        </label>
        <a href="#">Forget Password?</a>
    </div>

    <!-- Submit button -->
    <input id="btn" type="submit" name="login" value="LOGIN">

    <p>Don't have an account? <a href="register.php">Register here</a></p>
</form>
</div>

</body>
</html>
