<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include('../db_connect.php');

$selected_genre = $_GET['genre'] ?? '';
$username = $_SESSION['username'];
$user_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id FROM users WHERE username='$username' LIMIT 1"));
$user_id = $user_row['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Genres - BookBuddy</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="genres.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo"><i class="fa-solid fa-book"></i> BookBuddy</div>
    <div class="nav-links">
        <a href="userdashboard.php">Home</a>
        <a href="genres.php" class="active">Genres</a>
        <a href="history.php">History</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="welcome-badge">
        <i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['username']); ?>
    </div>
</div>

<!-- Genres Section -->
<div class="section">
    <h2>📚 Book Genres</h2>
    <div class="genres-list">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM genres ORDER BY name ASC");
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $genreName = htmlspecialchars($row['name']);
                echo "<div class='genre'><a href='genres.php?genre=".urlencode($genreName)."'>$genreName</a></div>";
            }
        } else {
            echo "<p class='center'>No genres available.</p>";
        }
        ?>
    </div>

    <?php if($selected_genre != ''): ?>
        <h2>📖 Books in "<?= htmlspecialchars($selected_genre); ?>"</h2>
        <div class="books">
        <?php
        $stmt = $conn->prepare("SELECT * FROM books WHERE genre=? ORDER BY added_date DESC");
        $stmt->bind_param("s", $selected_genre);
        $stmt->execute();
        $books = $stmt->get_result();

        if($books && $books->num_rows > 0){
            while($book = $books->fetch_assoc()){
                $title = htmlspecialchars($book['title']);
                $img = htmlspecialchars($book['book_image'] ?: 'uploads/default-book.png');
                $book_id = $book['id'];

                echo "<div class='book'>
                        <img src='../$img' alt='$title'>
                        <p>$title</p>
                        <a href='read_book.php?book_id=$book_id' target='_blank'>View PDF</a>
                      </div>";
            }
        } else {
            echo "<p style='text-align:center;'>No books found in this genre.</p>";
        }
        ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
