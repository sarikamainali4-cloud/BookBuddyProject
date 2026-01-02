<?php
include('../db_connect.php');

if (isset($_GET['id'])) {
    $book_id = $_GET['id'];

    // Remove PDF and image files
    $res = $conn->query("SELECT pdf_file, book_image FROM books WHERE id = $book_id");
    if ($res && $row = $res->fetch_assoc()) {
        if (file_exists('../'.$row['pdf_file'])) unlink('../'.$row['pdf_file']);
        if (!empty($row['book_image']) && file_exists('../'.$row['book_image'])) unlink('../'.$row['book_image']);
    }

    // Delete book (history deleted automatically if ON DELETE CASCADE is set)
    $stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $stmt->close();

    header("Location: admindashboard.php?msg=Book+deleted");
    exit();
}
?>
