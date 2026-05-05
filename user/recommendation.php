<?php
session_start();

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$username = $_SESSION['username'] ?? 'User';

$conn = mysqli_connect('localhost', 'root', '', 'bookbuddydb');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch user's read/downloaded books
$user_books = [];
$user_authors = [];
$user_genres = [];

$history_sql = "
    SELECT DISTINCT b.book_id, b.author, bg.genre_id
    FROM user_history uh
    JOIN book b ON uh.book_id = b.book_id
    LEFT JOIN book_genre bg ON b.book_id = bg.book_id
    WHERE uh.user_id = $user_id
";
$history_result = mysqli_query($conn, $history_sql);

if ($history_result && mysqli_num_rows($history_result) > 0) {
    while ($row = mysqli_fetch_assoc($history_result)) {
        $user_books[] = $row['book_id'];
        $user_authors[] = $row['author'];
        $user_genres[] = $row['genre_id'];
    }
}

$user_authors = array_unique($user_authors);
$user_genres = array_unique($user_genres);

$recommendations = [];

if (!empty($user_books)) {
    $authors_str = "'" . implode("','", array_map(function($a) use ($conn) {
        return mysqli_real_escape_string($conn, $a);
    }, $user_authors)) . "'";
    $genres_str = implode(',', array_map('intval', $user_genres));
    $book_ids_str = implode(',', array_map('intval', $user_books));

    $rec_sql = "
        SELECT DISTINCT b.*, i.image_name
        FROM book AS b
        LEFT JOIN image AS i ON b.book_id = i.book_id
        LEFT JOIN book_genre AS bg ON b.book_id = bg.book_id
        WHERE b.book_id NOT IN ($book_ids_str)
          AND (b.author IN ($authors_str) OR bg.genre_id IN ($genres_str))
        ORDER BY b.book_id DESC
        LIMIT 12
    ";

    $recommendations = mysqli_query($conn, $rec_sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>BookBuddy - Recommendations</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="homepage.css">
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
    <div class="container">
        <a class="navbar-brand fs-4" href="homepage.php">📚 BookBuddy</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="recommendation.php">Recommended</a></li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="history.php">History</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                <li class="nav-item"><span class="nav-link text-light">👤 <?php echo htmlspecialchars($username); ?></span></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Recommendations Section -->
<div class="container mt-5">
    <h2 class="text-center mb-4">Your Personalized Recommendations 📚</h2>
    <div class="row">
        <?php
        if (!empty($recommendations) && mysqli_num_rows($recommendations) > 0) {
            while ($book = mysqli_fetch_assoc($recommendations)) {
                $book_id = $book['book_id'];
                $title = $book['title'];
                $author = $book['author'];
                $image = !empty($book['image_name']) ? '../admin/Uploads/' . htmlspecialchars($book['image_name']) : '../admin/Uploads/default-book.jpg';
                ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?php echo $image; ?>" class="card-img-top" style="height:250px; object-fit:cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($title); ?></h5>
                            <p class="card-text mb-2"><?php echo htmlspecialchars($author); ?></p>
                            <div class="mt-auto">
                                <a href="viewdetails_button.php?book_id=<?php echo $book_id; ?>" class="btn btn-primary btn-sm w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p class='text-center fs-5'>No recommendations yet. Read or download some books to get suggestions!</p>";
        }
        mysqli_close($conn);
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
