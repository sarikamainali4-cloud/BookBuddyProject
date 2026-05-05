<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['premium_book_id'])) {
    header("Location: homepage.php");
    exit();
}

$conn = mysqli_connect('localhost','root','','bookbuddydb');
if (!$conn) die("DB connection failed: " . mysqli_connect_error());

$book_id = $_SESSION['premium_book_id'];
$user_id = $_SESSION['user_id'];

// Fetch book info
$book = mysqli_fetch_assoc(mysqli_query($conn,"SELECT title, pdflink, access_type FROM book WHERE book_id=$book_id"));
if (!$book) {
    echo "<script>alert('Book not found.'); window.location.href='homepage.php';</script>";
    exit();
}

// PDF path
$pdf_path = __DIR__ . "/../admin/Uploads/" . $book['pdflink'];

// Check user type
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT user_type FROM users WHERE id=$user_id"));
$is_premium = ($user && $user['user_type'] === 'premium');

// Determine download access
$can_download = false;
if ($book['access_type'] == 0 || ($book['access_type'] == 1 && $is_premium)) {
    $can_download = true;
} else {
    $payment_check = mysqli_query($conn, "SELECT * FROM payment WHERE user_id=$user_id AND book_id=$book_id AND payment_status='Completed' LIMIT 1");
    if ($payment_check && mysqli_num_rows($payment_check) > 0) $can_download = true;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment Successful</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background: #f2f4f8; }
        h2 { color: #4CAF50; }
        a { display: inline-block; margin: 10px; text-decoration: none; color: white; background: #5469d4; padding: 10px 20px; border-radius: 6px; transition: 0.3s; }
        a:hover { background: #4253c3; }
        .error { color: red; font-weight: bold; margin: 20px 0; }
        .info { color: #333; margin: 10px 0; }
    </style>
</head>
<body>
    <h2>🎉 Payment Successful!</h2>
    <h3><?php echo htmlspecialchars($book['title']); ?></h3>

    <?php if ($can_download && !empty($book['pdflink']) && file_exists($pdf_path)): ?>
        <p class="info">You can download your book below:</p>
        <a href="download-book.php?book_id=<?php echo $book_id; ?>">⬇ Download Book</a>
    <?php elseif (!$can_download): ?>
        <p class="error">You do not have access to download this premium book.</p>
        <a href="book_payment.php?book_id=<?php echo $book_id; ?>">Buy / Upgrade to Download</a>
    <?php else: ?>
        <p class="error">PDF file not found on server!</p>
    <?php endif; ?>

    <a href="homepage.php">⬅ Back to Home</a>
</body>
</html>