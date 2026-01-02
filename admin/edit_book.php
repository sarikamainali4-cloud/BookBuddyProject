<?php
include('../db_connect.php');

$msg = '';

// Get book ID from URL
if (!isset($_GET['id'])) {
    header("Location: admindashboard.php");
    exit();
}

$book_id = $_GET['id'];

// Fetch current book data
$stmt = $conn->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if (isset($_POST['update'])) {
    $title       = trim($_POST['book_title']);
    $author      = trim($_POST['author']);
    $isbn        = trim($_POST['isbn']);
    $genre       = trim($_POST['genre']);
    $description = trim($_POST['description']);
    $price       = trim($_POST['price']);
    $book_type   = $_POST['book_type']; // ✅ Added

    $uploadDir = __DIR__ . '/../uploads/';

    // Update PDF if new one uploaded
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] === 0) {
        if (file_exists('../'.$book['pdf_file'])) unlink('../'.$book['pdf_file']); // remove old PDF
        $pdfName = basename($_FILES['pdf_file']['name']);
        $pdfTarget = $uploadDir . $pdfName;
        move_uploaded_file($_FILES['pdf_file']['tmp_name'], $pdfTarget);
        $pdfPath = 'uploads/' . $pdfName;
    } else {
        $pdfPath = $book['pdf_file'];
    }

    // Update image if new one uploaded
    if (isset($_FILES['book_image']) && $_FILES['book_image']['error'] === 0) {
        if (!empty($book['book_image']) && file_exists('../'.$book['book_image'])) unlink('../'.$book['book_image']); // remove old image
        $imgName = basename($_FILES['book_image']['name']);
        $imgTarget = $uploadDir . $imgName;
        move_uploaded_file($_FILES['book_image']['tmp_name'], $imgTarget);
        $imagePath = 'uploads/' . $imgName;
    } else {
        $imagePath = $book['book_image'];
    }

    // Update database ✅ Include book_type
    $stmt = $conn->prepare("
        UPDATE books 
        SET title=?, author=?, isbn=?, genre=?, description=?, pdf_file=?, price=?, book_image=?, book_type=? 
        WHERE id=?
    ");
    $stmt->bind_param("ssssssdssi", $title, $author, $isbn, $genre, $description, $pdfPath, $price, $imagePath, $book_type, $book_id);
    
    if ($stmt->execute()) {
        $msg = "✅ Book updated successfully!";
        header("Location: admindashboard.php?msg=Book+updated");
        exit();
    } else {
        $msg = "❌ Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Book</title>
<link rel="stylesheet" href="edit_book.css">
</head>
<body>
<div class="container">
    <a href="admindashboard.php" class="back-btn">← Back</a>
    <h2>Edit Book</h2>

    <?php if(!empty($msg)) echo "<div class='msg'>$msg</div>"; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Book Title</label>
        <input type="text" name="book_title" value="<?= $book['title'] ?>" required>

        <label>Author</label>
        <input type="text" name="author" value="<?= $book['author'] ?>" required>

        <label>ISBN</label>
        <input type="text" name="isbn" value="<?= $book['isbn'] ?>">

        <label>Genre</label>
        <select name="genre" required>
            <option value="Romance" <?= $book['genre']=='Romance'?'selected':'' ?>>Romance</option>
            <option value="Sci-Fi" <?= $book['genre']=='Sci-Fi'?'selected':'' ?>>Sci-Fi</option>
            <option value="Thriller" <?= $book['genre']=='Thriller'?'selected':'' ?>>Thriller</option>
            <option value="Fantasy" <?= $book['genre']=='Fantasy'?'selected':'' ?>>Fantasy</option>
            <option value="Autobiography" <?= $book['genre']=='Autobiography'?'selected':'' ?>>Autobiography</option>
        </select>

        <label>Description</label>
        <textarea name="description"><?= $book['description'] ?></textarea>

        <label>Price (Rs.)</label>
        <input type="number" name="price" step="0.01" value="<?= $book['price'] ?>">

        <!-- ✅ Book Type added -->
        <label>Book Type:</label>
        <select name="book_type" required>
            <option value="free" <?= $book['book_type']=='free'?'selected':'' ?>>Free</option>
            <option value="premium" <?= $book['book_type']=='premium'?'selected':'' ?>>Premium</option>
        </select>

        <label>Replace PDF (optional)</label>
        <input type="file" name="pdf_file" accept="application/pdf">

        <label>Replace Book Image (optional)</label>
        <input type="file" name="book_image" accept="image/*">

        <input type="submit" name="update" value="Update Book">
    </form>
</div>
</body>
</html>
