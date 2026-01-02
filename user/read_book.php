<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include('../db_connect.php');

$book_id = isset($_GET['book_id']) ? (int)$_GET['book_id'] : 0;
$user_id = $_SESSION['user_id'];

if (!$book_id) {
    echo "<p style='text-align:center;'>Invalid book ID.</p>";
    exit();
}

/* 1️⃣ Get book info */
$stmt = $conn->prepare("SELECT pdf_file, book_type, price FROM books WHERE id=?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();

if (!$book) {
    echo "<p style='text-align:center;'>Book not found.</p>";
    exit();
}

/* 2️⃣ Check if PDF file exists */
if (!file_exists("../" . $book['pdf_file'])) {
    echo "<p style='text-align:center;'>File not found on server.</p>";
    exit();
}

/* 3️⃣ Free book → allow */
if ($book['book_type'] === 'free') {
    allowBook($conn, $user_id, $book_id, $book['pdf_file']);
}

/* 4️⃣ Premium book → check user */
$stmt = $conn->prepare("SELECT user_type FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($user['user_type'] === 'premium') {
    allowBook($conn, $user_id, $book_id, $book['pdf_file']);
}

/* 5️⃣ Normal user → check payment */
$stmt = $conn->prepare("SELECT id FROM payments WHERE user_id=? AND book_id=?");
$stmt->bind_param("ii", $user_id, $book_id);
$stmt->execute();
$paid = $stmt->get_result()->num_rows;

if ($paid > 0) {
    allowBook($conn, $user_id, $book_id, $book['pdf_file']);
}

/* 6️⃣ Otherwise → show Buy button */
echo "<div style='text-align:center;margin-top:50px;'>
        <h3>This is a Premium Book. Price: Rs {$book['price']}</h3>
        <a href='buy_book.php?book_id=$book_id'>
            <button style='padding:10px 20px;font-size:16px;'>Buy Now</button>
        </a>
      </div>";
exit();

/* 🔁 Reusable function */
function allowBook($conn, $user_id, $book_id, $pdf) {
    $stmt = $conn->prepare(
        "INSERT IGNORE INTO history (user_id, book_id, viewed_at) VALUES (?, ?, NOW())"
    );
    $stmt->bind_param("ii", $user_id, $book_id);
    $stmt->execute();

    header("Location: ../" . $pdf);
    exit();
}
?>
