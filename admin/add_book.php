<?php
include('../db_connect.php');

$msg = '';

if (isset($_POST['submit'])) {
    $title = trim($_POST['book_title']);
    $author = trim($_POST['author']);
    $isbn = trim($_POST['isbn']);
    $genre = trim($_POST['genre']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $book_type = $_POST['book_type']; // free or premium

    // Upload PDF
    $pdfPath = '';
    if (isset($_FILES['pdf_file']) && $_FILES['pdf_file']['error'] == 0) {
        $pdfName = time().'_'.basename($_FILES['pdf_file']['name']);
        $pdfPath = 'uploads/'.$pdfName;
        move_uploaded_file($_FILES['pdf_file']['tmp_name'], '../'.$pdfPath);
    }

    // Upload Image
    $imgPath = '';
    if (isset($_FILES['book_image']) && $_FILES['book_image']['error'] == 0) {
        $imgName = time().'_'.basename($_FILES['book_image']['name']);
        $imgPath = 'uploads/'.$imgName;
        move_uploaded_file($_FILES['book_image']['tmp_name'], '../'.$imgPath);
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO books (title, author, isbn, genre, description, price, pdf_file, book_image, book_type) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssdsss", $title, $author, $isbn, $genre, $description, $price, $pdfPath, $imgPath, $book_type);

    if ($stmt->execute()) {
        $msg = "✅ Book added successfully!";
    } else {
        $msg = "❌ Error: ".$stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Add Book</title>
<link rel="stylesheet" href="add_book.css">
</head>
<body>

<div class="container">
<h2>Add Book</h2>
<?php if($msg) echo "<div class='msg'>$msg</div>"; ?>

<form method="post" enctype="multipart/form-data">
    <label>Book Title:</label>
    <input type="text" name="book_title" required>

    <label>Author:</label>
    <input type="text" name="author" required>

    <label>ISBN:</label>
    <input type="text" name="isbn">

    <label>Genre:</label>
    <select name="genre" required>
        <option value="Romance">Romance</option>
        <option value="Sci-Fi">Sci-Fi</option>
        <option value="Thriller">Thriller</option>
        <option value="Fantasy">Fantasy</option>
        <option value="Autobiography">Autobiography</option>
    </select>

    <label>Description:</label>
    <textarea name="description"></textarea>

    <label>Price:</label>
    <input type="number" name="price" step="0.01">

    <label>Book Type:</label>
    <select name="book_type" required>
        <option value="free">Free</option>
        <option value="premium">Premium</option>
    </select>

    <label>Upload PDF:</label>
    <input type="file" name="pdf_file" accept="application/pdf" required>

    <label>Upload Book Image:</label>
    <input type="file" name="book_image" accept="image/*">

    <input type="submit" name="submit" value="Add Book">
</form>
</div>

</body>
</html>
