<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php"); // ← fixed
    exit();
}

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'bookbuddydb');
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// Get genre_id
$genre_id = isset($_GET['genre_id']) ? intval($_GET['genre_id']) : 0;
if ($genre_id > 0) {
    $stmt = mysqli_prepare($conn, "DELETE FROM genre WHERE genre_id=?");
    mysqli_stmt_bind_param($stmt, "i", $genre_id);
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['message'] = "Genre deleted successfully!";
    } else {
        $_SESSION['message'] = "Error deleting genre: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
} else {
    $_SESSION['message'] = "Invalid genre ID.";
}

mysqli_close($conn);
header("Location: genre_display_db.php");
exit();
