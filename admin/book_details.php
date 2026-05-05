<?php
session_start();

// Check if book_id is provided
$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
if ($book_id <= 0) {
    die("Invalid book ID.");
}

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'bookbuddydb');
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch book details with image
$sql = "SELECT b.*, i.image_name 
        FROM book b
        LEFT JOIN image i ON b.book_id = i.book_id
        WHERE b.book_id = $book_id
        LIMIT 1";

$result = mysqli_query($conn, $sql);
$book = mysqli_fetch_assoc($result);

if (!$book) {
    die("Book not found.");
}

// Determine image path
$imagePath = !empty($book['image_name']) ? "Uploads/".$book['image_name'] : "Uploads/no-image.png";

// Determine PDF path
$pdfPath = !empty($book['pdflink']) ? "Uploads/".$book['pdflink'] : "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($book['title']); ?> | Book Buddy</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { font-family: Arial, sans-serif; }
        .book-cover { max-width: 300px; margin-bottom: 20px; }
    </style>
</head>
<body>
<div class="container mt-5">
    <!-- Book Cover -->
    <?php if ($imagePath && file_exists($imagePath)): ?>
        <img src="<?php echo htmlspecialchars($imagePath); ?>" alt="Book Cover" class="book-cover img-fluid">
    <?php else: ?>
        <p>No Image Available</p>
    <?php endif; ?>

    <!-- Book Details -->
    <h1><?php echo htmlspecialchars($book['title']); ?></h1>
    <h4 class="text-muted">By <?php echo htmlspecialchars($book['author']); ?></h4>
    <p><strong>ISBN:</strong> <?php echo htmlspecialchars($book['isbn']); ?></p>
    <p><strong>Description:</strong><br><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
    <p>
        <strong>Price:</strong> 
        <?php echo $book['access_type'] == 0 ? "Free" : "Rs. ".number_format($book['price'], 2); ?>
    </p>

    <!-- PDF Download -->
    <?php if ($pdfPath && file_exists($pdfPath)): ?>
        <a href="<?php echo htmlspecialchars($pdfPath); ?>" class="btn btn-success" download>📥 Download PDF</a>
    <?php else: ?>
        <span class="text-danger">No PDF Available</span>
    <?php endif; ?>

    <a href="Homepage.php" class="btn btn-secondary">🏡 Back to Home</a>
</div>
</body>
</html>