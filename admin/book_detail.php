<?php
$conn = new mysqli("localhost","root","","bookbuddydb"); 
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Delete book
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM books WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: book_detail.php");
    exit;
}

// Update book
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $isbn = $_POST['isbn'];
    $description = $_POST['description'];
    $genre = $_POST['genre'];
    $pdf_link = $_POST['pdf_link'];
    $image = $_POST['image'];

    $stmt = $conn->prepare("UPDATE books SET title=?, author=?, isbn=?, description=?, genre=?, pdf_link=?, image=? WHERE id=?");
    $stmt->bind_param("sssssssi", $title, $author, $isbn, $description, $genre, $pdf_link, $image, $id);
    $stmt->execute();
    header("Location: book_detail.php");
    exit;
}

$result = $conn->query("SELECT * FROM books");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>📚 Manage Books</title>
    <style>
        body {
            background-color: #fff8e7; /* cream background */
            font-family: "Segoe UI", sans-serif;
            padding: 30px;
        }
        h2, h3 { color: #4a148c; }
        table {
            border-collapse: collapse;
            width: 100%;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th { background-color: #f4e1c1; }
        img { width: 50px; height: 50px; object-fit: cover; }
        a { color: #6a1b9a; text-decoration: none; }
        a:hover { text-decoration: underline; }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #6a1b9a;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 10px;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover { background-color: #4a148c; }
    </style>
</head>
<body>

<h2>📚 Book Details</h2>

<table>
    <tr>
        <th>Image</th>
        <th>Title</th>
        <th>Author</th>
        <th>ISBN</th>
        <th>Description</th>
        <th>Genre</th>
        <th>PDF Link</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td>
            <?php if (!empty($row['image'])): ?>
                <img src="../images/<?= htmlspecialchars($row['image']); ?>" alt="Book Image">
            <?php else: echo "N/A"; endif; ?>
        </td>
        <td><?= htmlspecialchars($row['title']); ?></td>
        <td><?= htmlspecialchars($row['author']); ?></td>
        <td><?= htmlspecialchars($row['isbn']); ?></td>
        <td><?= substr(htmlspecialchars($row['description']),0,50) . '...'; ?></td>
        <td><?= htmlspecialchars($row['genre']); ?></td>
        <td>
            <?php if (!empty($row['pdf_link'])): ?>
                <a href="../pdf/<?= htmlspecialchars($row['pdf_link']); ?>" target="_blank">View PDF</a>
            <?php else: echo "N/A"; endif; ?>
        </td>
        <td>
            <a href="?edit_id=<?= $row['id']; ?>">Edit</a> |
            <a href="?delete_id=<?= $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php if (isset($_GET['edit_id'])): 
    $edit_id = $_GET['edit_id'];
    $book = $conn->query("SELECT * FROM books WHERE id=$edit_id")->fetch_assoc();
?>
<h3>Edit Book</h3>
<form method="post">
    <input type="hidden" name="id" value="<?= $book['id']; ?>">

    <label>Image Filename:</label>
    <input type="text" name="image" value="<?= htmlspecialchars($book['image']); ?>">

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

    <label>PDF Link Filename:</label>
    <input type="text" name="pdf_link" value="<?= htmlspecialchars($book['pdf_link']); ?>">

    <button type="submit" name="update">Update Book</button>
</form>
<?php endif; ?>

</body>
</html>
