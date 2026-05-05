<?php
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
if ($book_id <= 0) {
    die("Invalid book ID.");
}

// Database connection
$conn = mysqli_connect("localhost", "root", "", "bookbuddydb");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch book info
$book_sql = "SELECT pdflink, access_type, title FROM book WHERE book_id = $book_id LIMIT 1";
$book_res = mysqli_query($conn, $book_sql);
$book = mysqli_fetch_assoc($book_res);

if (!$book) {
    die("Book not found.");
}

$pdf_file = __DIR__ . "/../admin/Uploads/" . $book['pdflink'];
$access_type = $book['access_type'];

// Fetch user type
$user_sql = "SELECT user_type FROM users WHERE id = $user_id LIMIT 1";
$user_res = mysqli_query($conn, $user_sql);
$user = mysqli_fetch_assoc($user_res);
$is_premium = ($user && $user['user_type'] === 'premium');

// Determine if download is allowed
$can_download = false;

if ($access_type == 0) {
    // Free book: anyone can download
    $can_download = true;
} elseif ($access_type == 1 && $is_premium) {
    // Premium book: premium user can download
    $can_download = true;
} elseif ($access_type == 1) {
    // Check if normal user purchased
    $payment_sql = "SELECT * FROM payment 
                    WHERE user_id = $user_id 
                      AND book_id = $book_id 
                      AND payment_status = 'Completed' 
                    LIMIT 1";
    $payment_res = mysqli_query($conn, $payment_sql);
    if ($payment_res && mysqli_num_rows($payment_res) > 0) {
        $can_download = true;
    }
}

// Deny access if not allowed
if (!$can_download) {
    echo "<p style='color:red; font-size:16px;'>You do not have access to download this premium book.</p>";
    echo "<a href='book_payment.php?book_id=$book_id' style='text-decoration:none; color:white; background:#007bff; padding:10px 15px; border-radius:5px;'>Buy / Upgrade to Download</a>";
    exit();
}

// Check if PDF exists
if (!file_exists($pdf_file)) {
    die("<p style='color:red; font-size:16px;'>PDF file not found on server.</p>");
}

// Log download history (if not already logged)
$history_sql = "SELECT * FROM user_history WHERE user_id=$user_id AND book_id=$book_id LIMIT 1";
$history_res = mysqli_query($conn, $history_sql);
if (mysqli_num_rows($history_res) == 0) {
    mysqli_query($conn, "INSERT INTO user_history (user_id, book_id) VALUES ($user_id, $book_id)");
}

// Force download
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . basename($pdf_file) . '"');
header('Content-Length: ' . filesize($pdf_file));
readfile($pdf_file);
exit();
?>