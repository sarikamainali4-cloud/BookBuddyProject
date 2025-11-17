<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - BookBuddy</title>
    <link rel="stylesheet" href="user.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<!-- ===== Navbar ===== -->
<div class="navbar">
    <div class="logo"><i class="fa-solid fa-book"></i> BookBuddy</div>
    
    <div class="nav-links">
        <a href="#">Home</a>
        <a href="#">Genres</a>
        <div class="search-box">
            <input type="text" placeholder="Search books...">
            <button><i class="fa fa-search"></i></button>
        </div>
        <a href="#">History</a>
        
        <a href="logout.php">Logout</a>
    </div>
     <!-- Welcome badge on the right -->
    <div class="welcome-badge">
        <i class="fa-solid fa-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
    </div>
</div>

<!-- ===== Hero Section ===== -->
   
<div class="hero">
    <h1>Stories That Stay With You Forever ✨</h1>
    <p>Find books that entertain, inspire, and leave a mark.</p>
    <button>Get Recommendations</button>
</div>


<!-- ===== Popular Reads Section ===== -->
<div class="section">
    <h2>🔥 Popular Reads</h2>
    <div class="books">
        <div class="book">
            <img src="https://m.media-amazon.com/images/I/71KilybDOoL.jpg" alt="Book 1">
            <p>The Folk of the Air</p>
        </div>
        <div class="book">
            <img src="https://m.media-amazon.com/images/I/81eB+7+CkUL.jpg" alt="Book 2">
            <p>It Ends With Us</p>
        </div>
        <div class="book">
            <img src="https://m.media-amazon.com/images/I/71aFt4+OTOL.jpg" alt="Book 3">
            <p>The Alchemist</p>
        </div>
        <div class="book">
            <img src="https://m.media-amazon.com/images/I/81gepf1eMqL.jpg" alt="Book 4">
            <p>Atomic Habits</p>
        </div>
    </div>
</div>

<!-- ===== Footer ===== -->
<div class="footer">
    &copy; 2025 BookBuddy. All Rights Reserved.
</div>

</body>
</html>
