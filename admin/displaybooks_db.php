<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'bookbuddydb'); 
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// Fetch books with images, genres, and PDFs
$sql = "SELECT b.book_id, b.title, b.author, b.isbn, b.description, b.pdflink,
               i.image_name,
               GROUP_CONCAT(g.genre_name SEPARATOR ', ') AS genres
        FROM book b
        LEFT JOIN image i ON b.book_id = i.book_id
        LEFT JOIN book_genre bg ON b.book_id = bg.book_id
        LEFT JOIN genre g ON bg.genre_id = g.genre_id
        GROUP BY b.book_id";

$result = mysqli_query($conn, $sql);
$books = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" />
<title>Manage Books - Book Buddy</title>
<style>
body { background-color: #f5e6d7; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #5c3d2e; }
h2 { color: #8b4513; }
.btn-primary { background-color: #a67c52; border-color: #8b4513; }
.btn-primary:hover { background-color: #8b4513; }
.btn-warning { background-color: #d4a373; border-color: #8b4513; }
.btn-danger { background-color: #8b4513; border-color: #8b4513; }
.btn-back { background-color: #a67c52; border-color: #8b4513; color: #fff; }
.btn-back:hover { background-color: #4a2e22; border-color: #4a2e22; }
table { background-color: #fffaf0; border-radius: 8px; }
th, td { color: #5c3d2e; vertical-align: middle; }
img { max-width: 80px; height: auto; border-radius: 8px; }
</style>
</head>
<body>
<div class="container mt-5">
    <a href="admindashboard.php" class="btn btn-back mb-3">← Back</a>
    <h2>Manage Books</h2>
    <a href="addbooks.php" class="btn btn-primary mb-3">Add New Book</a>

    <?php if (!empty($books)): ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Description</th>
                <th>Genres</th>
                <th>PDF Link</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($books as $book): ?>
            <tr>
                <td>
                    <?php
                    $imgPath = !empty($book['image_name']) ? "Uploads/".$book['image_name'] : "";
                    if ($imgPath && file_exists($imgPath)) {
                        echo '<img src="'.htmlspecialchars($imgPath).'" alt="Book Image">';
                    } else {
                        echo '<p>No Image Available</p>';
                    }
                    ?>
                </td>
                <td><?php echo htmlspecialchars($book['title']); ?></td>
                <td><?php echo htmlspecialchars($book['author']); ?></td>
                <td><?php echo htmlspecialchars($book['isbn']); ?></td>
                <td><?php echo htmlspecialchars($book['description']); ?></td>
                <td><?php echo htmlspecialchars($book['genres']); ?></td>
                <td>
                    <?php
                    $pdfPath = !empty($book['pdflink']) ? "Uploads/".$book['pdflink'] : "";
                    if ($pdfPath && file_exists($pdfPath)) {
                        echo '<a href="'.htmlspecialchars($pdfPath).'" target="_blank" class="btn btn-info btn-sm">Download PDF</a>';
                    } else {
                        echo '<p>No PDF Available</p>';
                    }
                    ?>
                </td>
                <td>
                    <a href="edit_book.php?book_id=<?php echo $book['book_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete_book.php?book_id=<?php echo $book['book_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\');">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No books available. Please add one.</p>
    <?php endif; ?>
</div>
</body>
</html>