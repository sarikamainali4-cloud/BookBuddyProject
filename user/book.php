<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$conn = mysqli_connect("localhost", "root", "", "bookbuddydb");
if (!$conn) die("Database connection failed: " . mysqli_connect_error());

// Get user info from session
$user_id = $_SESSION['user_id'];      // Use user_id directly from login.php session
$user_type = $_SESSION['user_type'];  // normal or premium

// Get book id from URL
if(!isset($_GET['id'])){
    die("No book selected.");
}
$book_id = (int)$_GET['id'];

// Fetch book details
$book_result = mysqli_query($conn, "SELECT * FROM books WHERE id=$book_id");
if(mysqli_num_rows($book_result) == 0){
    die("Book not found.");
}
$book = mysqli_fetch_assoc($book_result);

// Check access for premium books
$can_access = false;
if($book['book_type'] == 'free') {
    $can_access = true;
} elseif($book['book_type'] == 'premium') {
    if($user_type == 'premium') {
        $can_access = true;
    } else {
        // Check if normal user already purchased
        $check_payment = mysqli_query($conn, "SELECT * FROM payments WHERE user_id=$user_id AND book_id=$book_id");
        if(mysqli_num_rows($check_payment) > 0) $can_access = true;
    }
}

// Insert into history if user can access
if($can_access){
    $check_history = mysqli_query($conn, "SELECT * FROM history WHERE user_id=$user_id AND book_id=$book_id");
    if(mysqli_num_rows($check_history) == 0){
        mysqli_query($conn, "INSERT INTO history (user_id, book_id) VALUES ($user_id, $book_id)");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($book['title']); ?> - BookBuddy</title>
<link rel="stylesheet" href="view_book.css">
</head>
<body>

<div class="book-container">
    <img src="<?php echo htmlspecialchars($book['image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
    <h2><?php echo htmlspecialchars($book['title']); ?></h2>

    <?php if($can_access): ?>
        <p><a href="download.php?id=<?php echo $book_id; ?>">Download Book</a></p>
    <?php else: ?>
        <p>This is a premium book. <a href="buy.php?id=<?php echo $book_id; ?>">Buy Now</a></p>
    <?php endif; ?>

    <p><a href="history.php">View Your History</a></p>
    <p><a href="userdashboard.php">Back to Dashboard</a></p>
</div>

</body>
</html>
