<?php
session_start();

// Only block non-logged-in users
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Database connection
$conn = mysqli_connect("localhost", "root", "", "bookbuddydb");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Store user_type in session if not already set
if (!isset($_SESSION['user_type'])) {
    $user_id = $_SESSION['user_id'];
    $result = mysqli_query($conn, "SELECT user_type, username FROM users WHERE id = $user_id");
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_type'] = $row['user_type']; // 'normal' or 'premium'
        $_SESSION['username'] = $row['username'];
    } else {
        $_SESSION['user_type'] = 'normal';
        $_SESSION['username'] = 'User';
    }
}

// Fetch genre filter if selected
$genre_id = isset($_GET['genre']) ? intval($_GET['genre']) : 0;

// Fetch search query if entered
$search_query = isset($_GET['search_query']) ? trim($_GET['search_query']) : '';
$search_query_escaped = mysqli_real_escape_string($conn, $search_query);

// Main book query
$sql = "SELECT DISTINCT book.book_id, book.title, book.author, book.pdflink, book.access_type, image.image_name
        FROM book
        LEFT JOIN image ON book.book_id = image.book_id
        LEFT JOIN book_genre bg ON book.book_id = bg.book_id
        WHERE 1";

if (!empty($search_query)) {
    $sql .= " AND (book.title LIKE '%$search_query_escaped%' OR book.author LIKE '%$search_query_escaped%')";
}

if ($genre_id > 0) {
    $sql .= " AND bg.genre_id = $genre_id";
}

$sql .= " ORDER BY book.book_id DESC";
$result = mysqli_query($conn, $sql);

// Fetch paid books for the user
$paid_books = [];
$user_id = $_SESSION['user_id'];
$payment_sql = "SELECT book_id FROM payment WHERE user_id = $user_id AND payment_status = 'Completed'";
$payment_result = mysqli_query($conn, $payment_sql);
if ($payment_result) {
    while ($payment_row = mysqli_fetch_assoc($payment_result)) {
        $paid_books[] = $payment_row['book_id'];
    }
}

// Check if user has an active subscription
$has_active_subscription = false;
if ($_SESSION['user_type'] === 'premium') {
    $has_active_subscription = true;
}

// Fetch all genres for dropdown
$genres_list = [];
$genre_query = "SELECT * FROM genre ORDER BY genre_name";
$genre_result = mysqli_query($conn, $genre_query);
while ($g = mysqli_fetch_assoc($genre_result)) {
    $genres_list[] = $g;
}

$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BookBuddy - Home</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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
            <!-- Left links -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="recommendation.php">Recommended</a></li>
            </ul>

            <!-- Search bar + genre dropdown centered -->
            <form class="d-flex mx-auto" method="GET">
                <input type="text" name="search_query" class="form-control me-2" placeholder="Search by title or author" value="<?php echo htmlspecialchars($search_query); ?>">
                <select name="genre" class="form-select me-2">
                    <option value="0">All Genres</option>
                    <?php foreach ($genres_list as $g): ?>
                        <option value="<?php echo $g['genre_id']; ?>" <?php if($genre_id == $g['genre_id']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($g['genre_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-light" type="submit">Search</button>
            </form>

            <!-- Right links -->
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="history.php">History</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                <li class="nav-item"><span class="nav-link text-light">👤 <?php echo htmlspecialchars($username); ?></span></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero text-center py-5">
    <h1 class="display-5 fw-bold">Stories That Stay With You Forever ✨</h1>
    <p class="lead">Find books that entertain, inspire, and leave a mark.</p>
</div>

<!-- Books Section -->
<section class="container mt-5">
    <div class="row">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $book_id = $row['book_id'];
                $title = $row['title'];
                $author = $row['author'];
                $pdf_link = $row['pdflink'];
                $access_type = $row['access_type']; // 1 = Premium, 0 = Free

                // ✅ Fixed image path
                $image_path = !empty($row['image_name']) ? '../admin/Uploads/' . $row['image_name'] : '../admin/Uploads/default-book.jpg';

                // Fetch genres for this book
                $book_genres = [];
                $genre_sql = "SELECT g.genre_name FROM book_genre bg JOIN genre g ON bg.genre_id = g.genre_id WHERE bg.book_id = $book_id";
                $genre_result = mysqli_query($conn, $genre_sql);
                if ($genre_result) {
                    while ($g = mysqli_fetch_assoc($genre_result)) {
                        $book_genres[] = $g['genre_name'];
                    }
                }
                $genre_list = implode(', ', $book_genres);

                $badge_class = ($access_type == 1) ? "badge bg-danger" : "badge bg-success";
                $access_label = ($access_type == 1) ? "Premium" : "Free";
        ?>
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm rounded-3">
                <img src="<?php echo $image_path; ?>" class="card-img-top" alt="Book Cover">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo htmlspecialchars($title); ?></h5>
                    <p class="card-text mb-1"><strong>Author:</strong> <?php echo htmlspecialchars($author); ?></p>
                    <p class="card-text mb-2"><strong>Genres:</strong> <?php echo htmlspecialchars($genre_list); ?></p>
                    <span class="<?php echo $badge_class; ?> mb-2"><?php echo $access_label; ?></span>
                    <div class="mt-auto d-grid gap-2">
                        <a href="viewdetails_button.php?book_id=<?php echo $book_id; ?>" class="btn btn-primary btn-sm">View Details</a>

                        <?php
                        // Download logic
                        if ($_SESSION['user_type'] === 'premium' || $access_type == 0 || in_array($book_id, $paid_books)) {
                            echo '<a href="download-book.php?book_id=' . $book_id . '" class="btn btn-success btn-sm">Download Book</a>';
                        } else {
                            echo '<a href="preview.php?book_id=' . $book_id . '" class="btn btn-warning btn-sm">Read Preview</a>';
                        }
                        ?>

                    </div>
                </div>
            </div>
        </div>
        <?php
            }
        } else {
            echo "<p class='text-center mt-4 fs-5'>No books found matching your search or genre.</p>";
        }
        mysqli_close($conn);
        ?>
    </div>
</section>

<!-- Footer -->
<footer class="text-center py-3 mt-5 bg-primary text-light">
    <p class="mb-0">&copy; 2025 BookBuddy | Cozy Reads for Everyone</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>