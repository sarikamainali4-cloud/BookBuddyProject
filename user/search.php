<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "bookbuddydb";

$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Get search query
$searchQuery = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results - BookBuddy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="search.css">

</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo"><i class="fa-solid fa-book"></i> BookBuddy</div>
    <div class="nav-links">
        <a href="userdashboard.php">Home</a>
        <a href="genres.php">Genres</a>
        <a href="history.php">History</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="welcome-badge">
        <i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
    </div>
</div>

<!-- Search Results Section -->
<div class="section">
    <h2>🔍 Search Results for "<?php echo htmlspecialchars($searchQuery); ?>"</h2>
    
    <div class="books-list">
        <?php
        if (!empty($searchQuery)) {
            // Search in books table (assuming columns: title, author, genre_id, image)
            $query = "SELECT * FROM books WHERE title LIKE '%$searchQuery%' ORDER BY title ASC";
            $result = mysqli_query($conn, $query);

            if (!$result) {
                die("Query failed: " . mysqli_error($conn));
            }

            if(mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<div class='book'>";
                    echo "<img src='" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['title']) . "'>";
                    echo "<div class='book-title'>" . htmlspecialchars($row['title']) . "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p class='center'>No books found matching your search.</p>";
            }
        } else {
            echo "<p class='center'>Please enter a search term.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>
