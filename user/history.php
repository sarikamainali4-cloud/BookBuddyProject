<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include('../db_connect.php');

$user_id = $_SESSION['user_id']; // Use session id directly

// Fetch user history
$result = mysqli_query($conn, "
    SELECT b.id, b.title, b.book_image, h.viewed_at
    FROM reading_history h
    JOIN books b ON h.book_id = b.id
    WHERE h.user_id=$user_id
    ORDER BY h.viewed_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>History - BookBuddy</title>
<link rel="stylesheet" href="history.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">📚 BookBuddy</div>
    <div class="nav-links">
        <a href="userdashboard.php">Home</a>
        <a href="genres.php">Genres</a>
        <a href="history.php" class="active">History</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="welcome-badge">
        <i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['username']); ?>
    </div>
</div>

<!-- History Section -->
<div class="section">
    <h2>📖 Your Book History</h2>
    <div class="books-list">
        <?php
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo "<div class='book'>";
                echo "<a href='read_book.php?book_id=" . $row['id'] . "' target='_blank'>";
                echo "<img src='../" . htmlspecialchars($row['book_image']) . "' alt='" . htmlspecialchars($row['title']) . "'>";
                echo "<div class='book-title'>" . htmlspecialchars($row['title']) . "</div>";
                echo "<div class='center'><small>Viewed: " . $row['viewed_at'] . "</small></div>";
                echo "</a>";
                echo "</div>";
            }
        } else {
            echo "<p class='center'>You have no history yet.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>
