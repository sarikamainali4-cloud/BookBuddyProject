<?php
include('../db_connect.php');

// Delete book
if(isset($_GET['delete_id'])){
    $id = $_GET['delete_id'];
    $row = $conn->query("SELECT pdf_file, book_image FROM books WHERE id=$id")->fetch_assoc();
    if($row){
        if(file_exists('../'.$row['pdf_file'])) unlink('../'.$row['pdf_file']);
        if(!empty($row['book_image']) && file_exists('../'.$row['book_image'])) unlink('../'.$row['book_image']);
    }
    $conn->query("DELETE FROM books WHERE id=$id");
    header("Location: book_detail.php"); exit;
}

// Update book
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $desc = $_POST['description'];
    $genre = $_POST['genre'];
    $price = $_POST['price'];
    $book_type = $_POST['book_type']; // changed from 'type'
    $pdf = $_POST['pdf_file'];
    $img = $_POST['book_image'];

    $stmt = $conn->prepare("UPDATE books SET title=?, author=?, isbn=?, description=?, genre=?, price=?, book_type=?, pdf_file=?, book_image=? WHERE id=?");
    $stmt->bind_param("sssssdsssi", $title, $author, $isbn, $desc, $genre, $price, $book_type, $pdf, $img, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: book_detail.php"); exit;
}

// Fetch books
$books = $conn->query("SELECT * FROM books ORDER BY added_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Manage Books</title>
<link rel="stylesheet" href="book_detail.css">
</head>
<body>

<h2>Book Details</h2>
<table>
<tr>
<th>Image</th><th>Title</th><th>Author</th><th>ISBN</th><th>Description</th><th>Genre</th><th>Price</th><th>Type</th><th>PDF</th><th>Actions</th>
</tr>
<?php while($b=$books->fetch_assoc()): ?>
<tr>
<td><?= !empty($b['book_image']) ? "<img src='../".$b['book_image']."'>" : "N/A"; ?></td>
<td><?= htmlspecialchars($b['title']); ?></td>
<td><?= htmlspecialchars($b['author']); ?></td>
<td><?= htmlspecialchars($b['isbn']); ?></td>
<td><?= substr(htmlspecialchars($b['description']),0,50).'...'; ?></td>
<td><?= htmlspecialchars($b['genre']); ?></td>
<td><?= htmlspecialchars($b['price']); ?></td>
<td><?= htmlspecialchars($b['book_type']); ?></td> <!-- changed from type -->
<td><?= !empty($b['pdf_file']) ? "<a href='../".$b['pdf_file']."' target='_blank'>View PDF</a>" : "N/A"; ?></td>
<td>
<a href="?edit_id=<?= $b['id']; ?>">Edit</a> |
<a href="?delete_id=<?= $b['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php if(isset($_GET['edit_id'])):
$book = $conn->query("SELECT * FROM books WHERE id=".$_GET['edit_id'])->fetch_assoc(); ?>
<h3>Edit Book</h3>
<form method="post">
<input type="hidden" name="id" value="<?= $book['id']; ?>">
<label>Book Image Path:</label>
<input type="text" name="book_image" value="<?= htmlspecialchars($book['book_image']); ?>">
<label>Title:</label>
<input type="text" name="title" value="<?= htmlspecialchars($book['title']); ?>">
<label>Author:</label>
<input type="text" name="author" value="<?= htmlspecialchars($book['author']); ?>">
<label>ISBN:</label>
<input type="text" name="isbn" value="<?= htmlspecialchars($book['isbn']); ?>">
<label>Description:</label>
<textarea name="description"><?= htmlspecialchars($book['description']); ?></textarea>
<label>Genre:</label>
<input type="text" name="genre" value="<?= htmlspecialchars($book['genre']); ?>">
<label>Price:</label>
<input type="number" step="0.01" name="price" value="<?= htmlspecialchars($book['price']); ?>">
<label>Type:</label>
<select name="book_type"> <!-- changed from type -->
<option value="free" <?= $book['book_type']=='free'?'selected':''; ?>>Free</option>
<option value="premium" <?= $book['book_type']=='premium'?'selected':''; ?>>Premium</option>
</select>
<label>PDF File Path:</label>
<input type="text" name="pdf_file" value="<?= htmlspecialchars($book['pdf_file']); ?>">
<button type="submit" name="update">Update Book</button>
</form>
<?php endif; ?>

</body>
</html>
