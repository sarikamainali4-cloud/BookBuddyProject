<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: /BookBuddyproject/login.php");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "bookbuddydb");
if (!$conn) die("Connection failed: " . mysqli_connect_error());

$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
if ($book_id <= 0) die("Invalid Book ID");

// Fetch book info
$sql = "SELECT title, pdflink, access_type FROM book WHERE book_id = $book_id LIMIT 1";
$result = mysqli_query($conn, $sql);
$book = mysqli_fetch_assoc($result);
if (!$book) die("Book not found");

// Preview PDF path
$preview_file = '../Previews/Preview_' . $book_id . '.pdf';

// Check if user already purchased premium book
$user_id = $_SESSION['user_id'];
$paid_books = [];
$payment_sql = "SELECT book_id FROM payment WHERE user_id=$user_id AND book_id=$book_id AND payment_status='Completed'";
$payment_result = mysqli_query($conn, $payment_sql);
if ($payment_result && mysqli_num_rows($payment_result) > 0) {
    $paid_books[] = $book_id;
}

// Check active subscription
$has_active_subscription = false;
$sub_sql = "SELECT COUNT(*) as cnt FROM subscription WHERE user_id=$user_id AND status='Active' AND end_time>=NOW()";
$sub_result = mysqli_query($conn, $sub_sql);
if ($sub_result) {
    $row = mysqli_fetch_assoc($sub_result);
    if ($row['cnt'] > 0) $has_active_subscription = true;
}

// Determine which button to show
$show_buy_button = ($book['access_type'] == 1 && !in_array($book_id, $paid_books) && !$has_active_subscription);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Preview - <?php echo htmlspecialchars($book['title']); ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        iframe {
            width: 100%;
            height: 600px;
            border: 1px solid #ccc;
            margin-bottom: 20px;
        }
        .btn-custom {
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 18px;
            display: inline-block;
            text-decoration: none;
        }
        .buy-btn {
            background-color: #FFC107;
            color: #000;
        }
        .download-btn {
            background-color: #28a745;
            color: #fff;
        }
        .back-link {
            color: #007bff;
            text-decoration: none;
            font-size: 16px;
        }
    </style>
</head>
<body>
<div class="container my-4">
    <h2><?php echo htmlspecialchars($book['title']); ?> - Preview</h2>

    <?php if (file_exists($preview_file)): ?>
        <iframe src="<?php echo $preview_file; ?>"></iframe>
    <?php else: ?>
        <p>No preview available.</p>
    <?php endif; ?>

    <div class="text-center mt-3">
        <?php if ($show_buy_button): ?>
            <a href="book_payment.php?book_id=<?php echo $book_id; ?>" class="btn-custom buy-btn">
                Buy Now to Download Full Book
            </a>
        <?php else: ?>
            <a href="download-book.php?book_id=<?php echo $book_id; ?>" class="btn-custom download-btn">
                Download Full Book
            </a>
        <?php endif; ?>
    </div>

    <p class="text-center mt-3">
        <a href="book_details.php?book_id=<?php echo $book_id; ?>" class="back-link">
            ⬅ Back to Book Details
        </a>
    </p>
</div>
</body>
</html>
