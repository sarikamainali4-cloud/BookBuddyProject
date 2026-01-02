<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include('../db_connect.php');

$user_type = $_SESSION['user_type'] ?? 'Normal'; // Normal or Premium
$search = $_GET['q'] ?? '';

// Prepare SQL query based on user type and search
if ($search != '') {
    $like = "%$search%";
    if ($user_type == 'Normal') {
        $stmt = $conn->prepare("SELECT * FROM books WHERE (title LIKE ? OR description LIKE ?) AND type='Normal' ORDER BY added_date DESC");
    } else {
        $stmt = $conn->prepare("SELECT * FROM books WHERE title LIKE ? OR description LIKE ? ORDER BY added_date DESC");
    }
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $books = $stmt->get_result();
} else {
    if ($user_type == 'Normal') {
        $books = $conn->query("SELECT * FROM books WHERE type='Normal' ORDER BY added_date DESC");
    } else {
        $books = $conn->query("SELECT * FROM books ORDER BY added_date DESC");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - BookBuddy</title>
    <link rel="stylesheet" href="user.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo"><i class="fa-solid fa-book"></i> BookBuddy</div>
    <div class="nav-links">
        <a href="userdashboard.php">Home</a>
        <a href="genres.php">Genres</a>
        <form class="search-box" method="GET">
            <input type="text" name="q" placeholder="Search books..." value="<?= htmlspecialchars($search) ?>">
            <button><i class="fa fa-search"></i></button>
        </form>
        <a href="history.php">History</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="welcome-badge">
        <i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['username']) ?> (<?= $user_type ?>)
    </div>
</div>

<!-- Hero -->
<div class="hero">
    <h1>Stories That Stay With You Forever ✨</h1>
    <p>Find books that entertain, inspire, and leave a mark.</p>
</div>

<!-- Popular Reads Section -->
<div class="section">
    <h2>🔥 Popular Reads</h2>

    <div class="books">
        <?php foreach($books as $book): 
            $type = strtolower($book['type'] ?? 'free');
            $isPremium = ($type == 'premium');
            $image = !empty($book['image']) ? $book['image'] : 'default-book.png';
        ?>
        <div class="book-card <?= $isPremium ? 'premium' : '' ?> <?= $isPremium && $user_type=='Normal' ? 'blurred' : '' ?>">
            
            <!-- Book Image -->
            <div class="book-image">
                <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($book['title']) ?>">
                <span class="book-label <?= $isPremium ? '' : 'free' ?>"><?= ucfirst($type) ?></span>
            </div>

            <!-- Book Info -->
            <div class="book-info">
                <h3><?= htmlspecialchars($book['title']) ?></h3>
                <p>by <?= htmlspecialchars($book['author']) ?></p>
                <p class="description"><?= htmlspecialchars($book['description'] ?? '') ?></p>
            </div>

            <!-- Buttons -->
            <div class="book-buttons">
                <a href="view.php?id=<?= $book['id'] ?>" class="btn details-btn">View Details</a>

                <?php if($isPremium && $user_type=='Normal'): ?>
                    <span class="btn disabled-btn">Purchase Required</span>
                <?php else: ?>
                    <a href="download.php?id=<?= $book['id'] ?>" class="btn download-btn">Download</a>
                <?php endif; ?>
            </div>

        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Footer -->
<div class="footer">&copy; 2025 BookBuddy. All Rights Reserved.</div>

</body>
</html>
