<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect('localhost', 'root', '', 'bookbuddydb');
if (!$conn) die("Database connection failed: " . mysqli_connect_error());

$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
if ($book_id <= 0) die("Invalid book ID.");

// Fetch book info
$sql = "SELECT b.book_id, b.title, b.author, b.price, b.access_type, b.pdflink, b.preview_link, i.image_name
        FROM book b
        LEFT JOIN image i ON b.image_id = i.image_id
        WHERE b.book_id = $book_id LIMIT 1";
$result = mysqli_query($conn, $sql);
if (!$result || mysqli_num_rows($result) == 0) die("Book not found.");

$book = mysqli_fetch_assoc($result);

// Determine price message
$price_msg = ($book['access_type'] == 0) 
    ? "Free" 
    : "Premium Book Price: ₹" . number_format($book['price'], 2);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($book['title']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f4f8; margin: 0; padding: 20px; }
        .book-container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .book-title { font-size: 28px; font-weight: bold; margin-bottom: 5px; }
        .book-author { font-size: 18px; color: #555; margin-bottom: 15px; }
        .book-image { max-width: 200px; margin-bottom: 15px; }
        .price { font-size: 20px; margin-bottom: 15px; color: #333; }
        iframe { border: 1px solid #ddd; margin-bottom: 15px; border-radius: 5px; }
        .btn { display: inline-block; text-decoration: none; background: #5469d4; color: white; padding: 10px 20px; border-radius: 6px; margin-right: 10px; }
        .btn:hover { background: #4253c3; }
    </style>
</head>
<body>
    <div class="book-container">
        <div class="book-title"><?php echo htmlspecialchars($book['title']); ?></div>
        <div class="book-author">by <?php echo htmlspecialchars($book['author']); ?></div>
        
        <?php if (!empty($book['image_name'])): ?>
            <img src="../uploads/<?php echo htmlspecialchars($book['image_name']); ?>" class="book-image">
        <?php endif; ?>

        <div class="price"><?php echo $price_msg; ?></div>

        <?php if (!empty($book['preview_link'])): ?>
            <h4>Preview:</h4>
            <iframe src="../uploads/<?php echo htmlspecialchars($book['preview_link']); ?>" width="100%" height="400"></iframe>
        <?php endif; ?>

        <?php if ($book['access_type'] == 0): ?>
            <a href="download-book.php?book_id=<?php echo $book['book_id']; ?>" class="btn">Download Free Book</a>
        <?php else: ?>
            <a href="book_payment.php?book_id=<?php echo $book['book_id']; ?>" class="btn">Buy Now to Download Full Book</a>
        <?php endif; ?>

        <a href="homepage.php" class="btn">⬅ Back to Home</a>
    </div>
</body>
</html>
