<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'bookbuddydb');
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// Ensure Uploads folder exists
if (!is_dir("Uploads")) mkdir("Uploads", 0777, true);

// Sanitize book_id
$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
if ($book_id <= 0) die("Invalid book ID.");

// Fetch book with image and genres
$sql = "SELECT b.*, i.image_name,
               GROUP_CONCAT(bg.genre_id) AS genre_ids
        FROM book b
        LEFT JOIN image i ON b.book_id = i.book_id
        LEFT JOIN book_genre bg ON b.book_id = bg.book_id
        WHERE b.book_id = $book_id
        GROUP BY b.book_id, i.image_name";
$result = mysqli_query($conn, $sql);
$book = mysqli_fetch_assoc($result);

$all_genres_res = mysqli_query($conn, "SELECT * FROM genre");
$all_genres = mysqli_fetch_all($all_genres_res, MYSQLI_ASSOC);

$selected_genres = !empty($book['genre_ids']) ? array_map('intval', explode(',', $book['genre_ids'])) : [];

$imagePath = !empty($book['image_name']) ? "Uploads/".$book['image_name'] : "";
$pdfPath = !empty($book['pdflink']) ? "Uploads/".$book['pdflink'] : "";

$isbn_error = $pdf_error = $image_error = '';

// ===== POST handling =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $genre_ids = $_POST['genres'] ?? [];

    // Clean ISBN: remove hyphens and spaces for validation
    $isbn_clean = str_replace(['-', ' '], '', $isbn);

    // Validate 13 digits
    if (!preg_match('/^\d{13}$/', $isbn_clean)) {
        $isbn_error = "ISBN must be exactly 13 digits (numbers only)";
    }

    if (empty($isbn_error)) {
        // Update book table
        $update_sql = "UPDATE book SET title='$title', author='$author', isbn='$isbn', description='$description' WHERE book_id=$book_id";
        if (!mysqli_query($conn, $update_sql)) {
            die("Error updating book: " . mysqli_error($conn));
        }

        // Update genres
        mysqli_query($conn, "DELETE FROM book_genre WHERE book_id=$book_id");
        foreach ($genre_ids as $gid) {
            $gid = intval($gid);
            mysqli_query($conn, "INSERT INTO book_genre (book_id, genre_id) VALUES ($book_id, $gid)");
        }

        // Handle image
        if (!empty($_FILES['image']['name'])) {
            $image_name = time().'_'.basename($_FILES['image']['name']);
            $image_tmp = $_FILES['image']['tmp_name'];

            // delete old image
            $oldImgRes = mysqli_query($conn, "SELECT image_name FROM image WHERE book_id=$book_id");
            $oldImg = mysqli_fetch_assoc($oldImgRes)['image_name'] ?? '';
            if ($oldImg && file_exists("Uploads/".$oldImg)) unlink("Uploads/".$oldImg);

            move_uploaded_file($image_tmp, "Uploads/".$image_name);

            $checkImage = mysqli_query($conn, "SELECT * FROM image WHERE book_id=$book_id");
            if (mysqli_num_rows($checkImage) > 0) {
                mysqli_query($conn, "UPDATE image SET image_name='$image_name' WHERE book_id=$book_id");
            } else {
                mysqli_query($conn, "INSERT INTO image (book_id, image_name) VALUES ($book_id, '$image_name')");
            }
        }

        // Handle PDF
        if (!empty($_FILES['pdf']['name'])) {
            $pdf_name = time().'_'.basename($_FILES['pdf']['name']);
            $pdf_tmp = $_FILES['pdf']['tmp_name'];

            // delete old pdf
            $oldPdfRes = mysqli_query($conn, "SELECT pdflink FROM book WHERE book_id=$book_id");
            $oldPdf = basename(mysqli_fetch_assoc($oldPdfRes)['pdflink'] ?? '');
            if ($oldPdf && file_exists("Uploads/".$oldPdf)) unlink("Uploads/".$oldPdf);

            move_uploaded_file($pdf_tmp, "Uploads/".$pdf_name);
            mysqli_query($conn, "UPDATE book SET pdflink='$pdf_name' WHERE book_id=$book_id");
        }

        header("Location: displaybooks_db.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Book - <?php echo htmlspecialchars($book['title']); ?></title>
<style>
body {
    font-family: Arial;
    background: url('bookpic1.jpg') no-repeat center center/cover;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
.container {
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 12px;
    width: 500px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.2);
}
h2 { text-align: center; color: #4E3B31; }
.form-group { margin-bottom: 15px; }
label { display: block; margin-bottom: 5px; color: #6F4C3E; }
input, textarea, select { width: 100%; padding: 10px; border: 1px solid #C2B280; border-radius: 6px; }
button { width: 100%; padding: 12px; background: #8B5A2B; color: white; border: none; border-radius: 6px; cursor: pointer; }
button:hover { background: #A0522D; }
.back-btn { display: inline-block; margin-bottom: 10px; color: white; background: red; padding: 6px 10px; border-radius: 5px; text-decoration: none; }
.current-file { margin-top: 5px; font-size: 0.9em; }
</style>
</head>
<body>

<div class="container">
<a href="displaybooks_db.php" class="back-btn">Back</a>

<form action="" method="POST" enctype="multipart/form-data">
<h2>Edit Book</h2>

<div class="form-group">
<label>Title</label>
<input type="text" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>
</div>

<div class="form-group">
<label>Author</label>
<input type="text" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>
</div>

<div class="form-group">
<label>ISBN</label>
<input type="text" name="isbn" value="<?php echo htmlspecialchars($book['isbn']); ?>" required>
<?php if (!empty($isbn_error)) echo '<div style="color:red">'.$isbn_error.'</div>'; ?>
</div>

<div class="form-group">
<label>Genres</label>
<select name="genres[]" multiple required>
<?php foreach($all_genres as $g): ?>
    <option value="<?php echo $g['genre_id']; ?>" <?php echo in_array($g['genre_id'], $selected_genres) ? 'selected' : ''; ?>>
        <?php echo htmlspecialchars($g['genre_name']); ?>
    </option>
<?php endforeach; ?>
</select>
</div>

<div class="form-group">
<label>Upload PDF</label>
<input type="file" name="pdf" accept=".pdf">
<?php if($pdfPath && file_exists($pdfPath)): ?>
    <div class="current-file">Current PDF: <a href="<?php echo $pdfPath; ?>" target="_blank">View PDF</a></div>
<?php endif; ?>
</div>

<div class="form-group">
<label>Description</label>
<textarea name="description" required><?php echo htmlspecialchars($book['description']); ?></textarea>
</div>

<div class="form-group">
<label>Upload Cover Image</label>
<input type="file" name="image" accept="image/*">
<?php if($imagePath && file_exists($imagePath)): ?>
    <div class="current-file">Current Image:</div>
    <img src="<?php echo $imagePath; ?>" alt="Book Image" style="max-width:120px;margin-top:5px;border-radius:6px;">
<?php endif; ?>
</div>

<button type="submit">Update Book</button>
</form>
</div>

</body>
</html>