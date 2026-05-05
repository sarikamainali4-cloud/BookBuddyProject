<?php
session_start();

// ✅ Only allow admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php"); // Adjust path if needed
    exit();
}

// Check form submission
if (isset($_POST['add_genre'])) {
    $genre_name = trim($_POST['genre']);
    $description = trim($_POST['description']);
    $admin_id = $_SESSION['admin_id']; // Use logged-in admin

    // Validation
    if (empty($genre_name) || empty($description)) {
        $_SESSION['message'] = "Both genre name and description are required.";
        header("Location: addgenre.php");
        exit();
    }

    if (strlen($description) > 500) {
        $_SESSION['message'] = "Description should not exceed 500 characters.";
        header("Location: addgenre.php");
        exit();
    }

    // Database connection
    $conn = mysqli_connect('localhost', 'root', '', 'bookbuddydb');
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Check if genre already exists
    $stmt = mysqli_prepare($conn, "SELECT genre_id FROM genre WHERE genre_name = ?");
    mysqli_stmt_bind_param($stmt, "s", $genre_name);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        $_SESSION['message'] = "Genre already exists!";
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
        header("Location: addgenre.php");
        exit();
    }
    mysqli_stmt_close($stmt);

    // Insert new genre safely
    $stmt = mysqli_prepare($conn, "INSERT INTO genre (genre_name, description, admin_id) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssi", $genre_name, $description, $admin_id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['message'] = "Genre added successfully!";
    } else {
        $_SESSION['message'] = "Error adding genre: " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // Redirect to genre display page
    header("Location: genre_display_db.php");
    exit();
}
?>
