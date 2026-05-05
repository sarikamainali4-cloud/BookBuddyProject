<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'bookbuddydb');
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// Get genre_id
$genre_id = isset($_GET['genre_id']) ? intval($_GET['genre_id']) : 0;
if ($genre_id <= 0) {
    $_SESSION['message'] = "Invalid genre ID.";
    header("Location: genre_display_db.php");
    exit();
}

// Fetch genre
$stmt = mysqli_prepare($conn, "SELECT * FROM genre WHERE genre_id=?");
mysqli_stmt_bind_param($stmt, "i", $genre_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$genre = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$genre) {
    $_SESSION['message'] = "Genre not found.";
    header("Location: genre_display_db.php");
    exit();
}

// Handle POST update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $genre_name = trim($_POST['genre_name']);
    $description = trim($_POST['description']);

    if ($genre_name !== '') {
        $stmt = mysqli_prepare($conn, "UPDATE genre SET genre_name=?, description=? WHERE genre_id=?");
        mysqli_stmt_bind_param($stmt, "ssi", $genre_name, $description, $genre_id);
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['message'] = "Genre updated successfully!";
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
            header("Location: genre_display_db.php");
            exit();
        } else {
            $_SESSION['message'] = "Error updating genre: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['message'] = "Genre name cannot be empty.";
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Genre - BookBuddy</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f5e6d7; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #5c3d2e;
        }
        h2 {
            text-align: center;
            margin-top: 20px;
            color: #8b4513;
        }
        .form-container {
            max-width: 500px;
            margin: 30px auto;
            background-color: #fffaf0;
            padding: 20px;
            border-radius: 8px;
        }
        .btn-primary {
            background-color: #a67c52;
            border-color: #8b4513;
        }
        .btn-primary:hover {
            background-color: #8b4513;
        }
    </style>
</head>
<body>
    <div class="container form-container">
        <h2>Edit Genre</h2>
        <?php
        if (isset($_SESSION['message'])) {
            echo "<div class='alert alert-info'>{$_SESSION['message']}</div>";
            unset($_SESSION['message']);
        }
        ?>
        <form method="POST">
            <div class="form-group">
                <label for="genre_name">Genre Name</label>
                <input type="text" name="genre_name" id="genre_name" class="form-control" value="<?php echo htmlspecialchars($genre['genre_name']); ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" class="form-control" required><?php echo htmlspecialchars($genre['description']); ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Update Genre</button>
            <a href="genre_display_db.php" class="btn btn-secondary btn-block mt-2">Cancel</a>
        </form>
    </div>
</body>
</html>
