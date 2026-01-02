<?php
session_start();
include('../db_connect.php'); // Connect to your database

// Check if admin is logged in
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch total users
$result = $conn->query("SELECT COUNT(*) AS total FROM users");
$totalUsers = $result->fetch_assoc()['total'];

// Fetch total genres
$result = $conn->query("SELECT COUNT(*) AS total FROM genres");
$totalGenres = $result->fetch_assoc()['total'];

// Fetch total books
$result = $conn->query("SELECT COUNT(*) AS total FROM books");
$totalBooks = $result->fetch_assoc()['total'];

// Fetch 5 recently added books
$result = $conn->query("SELECT id, title, author FROM books ORDER BY added_date DESC LIMIT 5");
$recentBooks = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<!-- Google Fonts & Font Awesome -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- External CSS -->
<link rel="stylesheet" href="admin.css">
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">📖 BookBuddy</div>
    <a href="view_users.php"><i class="fa-solid fa-users"></i> User Details</a>
    <a href="add_genre.php"><i class="fa-solid fa-list"></i> Add Genre</a>
    <a href="add_book.php"><i class="fa-solid fa-book-medical"></i> Add Book</a>
    <a href="book_detail.php"><i class="fa-solid fa-book"></i> Book Details</a>
    <a href="payments.php"><i class="fa-solid fa-dollar-sign"></i> Payment Details</a>
    <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="header">
        <h1>Welcome, <?php echo $_SESSION['username']; ?>!</h1>
    </div>

    <!-- Cards -->
    <div class="cards">
        <div class="card" data-target="<?php echo $totalUsers; ?>">
            <h3>Total Users</h3>
            <p>0</p>
            <i class="fa-solid fa-users"></i>
        </div>
        <div class="card" data-target="<?php echo $totalGenres; ?>">
            <h3>Total Genres</h3>
            <p>0</p>
            <i class="fa-solid fa-list"></i>
        </div>
        <div class="card" data-target="<?php echo $totalBooks; ?>">
            <h3>Total Books</h3>
            <p>0</p>
            <i class="fa-solid fa-book"></i>
        </div>
    </div>

    <!-- Recently Added Books Table -->
    <div class="recent-books">
        <h2>Recently Added Books</h2>
        <table>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Action</th>
            </tr>
            <?php if(count($recentBooks) > 0): ?>
                <?php foreach($recentBooks as $book): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['title']); ?></td>
                        <td><?php echo htmlspecialchars($book['author']); ?></td>
                        <td>
                            <a href="edit_book.php?id=<?php echo $book['id']; ?>">Edit</a> |
                            <a href="delete_book.php?id=<?php echo $book['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">No books found.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<!-- Animated Counters -->
<script>
const counters = document.querySelectorAll('.card p');
counters.forEach(counter => {
    const target = +counter.parentElement.dataset.target;
    let count = 0;
    const step = target / 100;

    function update() {
        count += step;
        if(count < target){
            counter.textContent = Math.ceil(count);
            requestAnimationFrame(update);
        } else {
            counter.textContent = target;
        }
    }
    update();
});
</script>

</body>
</html>
