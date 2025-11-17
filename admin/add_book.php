<?php
include('../db_connect.php'); // Connect to database

$msg = '';

// When the form is submitted
if (isset($_POST['submit'])) {
    $title       = trim($_POST['book_title']);
    $author      = trim($_POST['author']);
    $isbn        = trim($_POST['isbn']);
    $genre       = trim($_POST['genre']);
    $description = trim($_POST['description']);
    $price       = trim($_POST['price']);

    // Upload PDF file
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === 0) {
        $uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $pdfName = basename($_FILES['pdf_file']['name']);
        $target  = $uploadDir . $pdfName;

        if (move_uploaded_file($_FILES['pdf_file']['tmp_name'], $target)) {
            $pdfPath = 'uploads/' . $pdfName;

            // Insert data into database
            $stmt = $conn->prepare("INSERT INTO books (title, author, isbn, genre, description, pdf_file, price) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt) die("Database error: " . $conn->error);

            $stmt->bind_param("ssssssd", $title, $author, $isbn, $genre, $description, $pdfPath, $price);
            if ($stmt->execute()) {
                $msg = "✅ Book added successfully!";
            } else {
                $msg = "❌ Database error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $msg = "⚠️ Failed to upload PDF.";
        }
    } else {
        $msg = "⚠️ Please select a PDF file.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Add Book</title>
<style>
    body { background: #fff8e7; font-family: Arial; display: flex; justify-content: center; padding: 40px 0; margin: 0; }
    .container { background: #fff; width: 400px; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px #ccc; }
    h2 { color: #4a148c; text-align: center; }
    label { display: block; margin-top: 10px; font-weight: bold; }
    input, select, textarea { width: 100%; padding: 8px; margin-top: 5px; border-radius: 5px; border: 1px solid #ccc; }
    textarea { resize: vertical; }
    input[type="submit"] { margin-top: 15px; background: #6a1b9a; color: #fff; border: none; cursor: pointer; padding: 10px; }
    input[type="submit"]:hover { background: #4a148c; }
    .msg { margin-top: 10px; color: green; }
    .back-btn { text-decoration: none; display: inline-block; margin-bottom: 10px; color: #fff; background: #9c27b0; padding: 5px 10px; border-radius: 5px; }
    .back-btn:hover { background: #7b1fa2; }
</style>
</head>
<body>
<div class="container">
    <a href="admin_dashboard.php" class="back-btn">← Back</a>
    <h2>Add Book</h2>

    <?php if (!empty($msg)) echo "<div class='msg'>$msg</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Book Title</label>
        <input type="text" name="book_title" placeholder="Enter book title" required>

        <label>Author</label>
        <input type="text" name="author" placeholder="Enter author name" required>

        <label>ISBN</label>
        <input type="text" name="isbn" placeholder="Enter ISBN">

        <label>Genre</label>
        <select name="genre" required>
            <option value="Romance">Romance</option>
            <option value="Sci-Fi">Sci-Fi</option>
            <option value="Thriller">Thriller</option>
            <option value="Fantasy">Fantasy</option>
            <option value="Autobiography">Autobiography</option>
        </select>

        <label>Description</label>
        <textarea name="description" placeholder="Enter book description"></textarea>

        <label>Price (Rs.)</label>
        <input type="number" name="price" step="0.01" placeholder="Enter price">

        <label>Upload PDF</label>
        <input type="file" name="pdf_file" accept="application/pdf" required>

        <input type="submit" name="submit" value="Add Book">
    </form>
</div>
</body>
</html>
