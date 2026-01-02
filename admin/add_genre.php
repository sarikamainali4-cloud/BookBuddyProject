<?php
include('../db_connect.php');
session_start();

$message = "";

// ---------- Handle Add Genre ----------
if (isset($_POST['add_genre'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];

    if ($conn->query("INSERT INTO genres (name, description) VALUES ('$name', '$description')")) {
        $message = "Genre added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// ---------- Handle Update Genre ----------
if (isset($_POST['update_genre'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];

    if ($conn->query("UPDATE genres SET name='$name', description='$description' WHERE id=$id")) {
        $message = "Genre updated successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// ---------- Handle Delete Genre ----------
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM genres WHERE id=$id");
    header("Location: add_genre.php");
    exit;
}

// ---------- Handle Edit Request ----------
$edit_genre = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM genres WHERE id=$id");
    if ($result && $result->num_rows > 0) {
        $edit_genre = $result->fetch_assoc();
    } else {
        $message = "Genre not found.";
    }
}

// ---------- Fetch all genres ----------
$genres_result = $conn->query("SELECT * FROM genres");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Genres</title>
<link rel="stylesheet" href="add_genre.css">

</head>
<body>

  <div class="container">
    <h2>📚 Manage Genres</h2>

    <?php if($message) echo "<p style='color:green; font-weight:bold;'>$message</p>"; ?>

    <!-- Add / Edit Form -->
    <form action="" method="POST" style="margin-bottom: 20px;">
        <input type="hidden" name="id" value="<?= $edit_genre['id'] ?? '' ?>">
        <label>Genre Name:</label><br>
        <input type="text" name="name" value="<?= $edit_genre['name'] ?? '' ?>" required><br><br>
        <label>Description:</label><br>
        <textarea name="description"><?= $edit_genre['description'] ?? '' ?></textarea><br><br>
        <button type="submit" name="<?= $edit_genre ? 'update_genre' : 'add_genre' ?>" class="add-btn">
            <?= $edit_genre ? 'Update Genre' : '+ Add Genre' ?>
        </button>
        <?php if($edit_genre): ?>
            <a href="add_genre.php" class="add-btn" style="background:#922b21; margin-left:10px;">Cancel Edit</a>
        <?php endif; ?>
    </form>

    <!-- Genres Table -->
    <table>
      <tr>
        <th>ID</th>
        <th>Genre Name</th>
        <th>Description</th>
        <th>Actions</th>
      </tr>

      <?php
      if ($genres_result && $genres_result->num_rows > 0) {
        while ($row = $genres_result->fetch_assoc()) {
          echo "<tr>
                  <td>{$row['id']}</td>
                  <td>{$row['name']}</td>
                  <td>{$row['description']}</td>
                  <td>
                    <a href='?edit={$row['id']}'><button class='action-btn edit-btn'>Edit</button></a>
                    <a href='?delete={$row['id']}' onclick='return confirm(\"Are you sure you want to delete this genre?\");'>
                      <button class='action-btn delete-btn'>Delete</button>
                    </a>
                  </td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='4'>No genres found.</td></tr>";
      }
      ?>
    </table>
  </div>

</body>
</html>
