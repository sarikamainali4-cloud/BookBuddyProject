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
  <style>
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background-color: #fdf6ec; /* cream */
      margin: 0;
      padding: 20px;
    }

    .container {
      background: #fff;
      border-radius: 10px;
      padding: 25px 35px;
      max-width: 900px;
      margin: 40px auto;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
      border: 1px solid #e0c7a1;
    }

    h2 {
      color: #5c3317;
      margin-bottom: 20px;
    }

    .add-btn {
      background-color: #c27b36;
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 5px;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }

    .add-btn:hover {
      background-color: #a35f25;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background-color: #fffdf9;
    }

    th, td {
      padding: 12px 10px;
      border-bottom: 1px solid #d6b38a;
      text-align: left;
    }

    th {
      background-color: #f4e1c6;
      color: #4b2e05;
    }

    tr:hover {
      background-color: #fff5e1;
    }

    .action-btn {
      padding: 6px 12px;
      border: none;
      border-radius: 5px;
      color: white;
      cursor: pointer;
      font-size: 14px;
      transition: 0.3s;
    }

    .edit-btn {
      background-color: #a35f25;
    }

    .edit-btn:hover {
      background-color: #8b4c18;
    }

    .delete-btn {
      background-color: #c0392b;
    }

    .delete-btn:hover {
      background-color: #922b21;
    }

    input[type="text"], textarea {
      width: 50%;
      padding: 8px;
      margin-bottom: 10px;
      border-radius: 5px;
      border: 1px solid #d6b38a;
      font-size: 14px;
    }
  </style>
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
