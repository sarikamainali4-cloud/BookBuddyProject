<?php
session_start();

$conn = mysqli_connect('localhost', 'root', '', 'bookbuddydb');
if (!$conn) die("Connection failed: " . mysqli_connect_error());

// Ensure Uploads folder exists
if (!is_dir("Uploads")) mkdir("Uploads", 0777, true);

if(isset($_POST['add_book'])) {

    // Escape input to prevent SQL errors
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $access_type = $_POST['access_type'];
    $price = ($access_type == 1) ? $_POST['price'] : 0;
    $genres = $_POST['genres'] ?? [];

    // INSERT BOOK
    mysqli_query($conn, "INSERT INTO book 
    (title, author, isbn, description, access_type, price, admin_Id) 
    VALUES 
    ('$title','$author','$isbn','$description','$access_type','$price','{$_SESSION['admin_id']}')");

    $book_id = mysqli_insert_id($conn);

    // INSERT GENRES
    foreach($genres as $gid) {
        mysqli_query($conn, "INSERT INTO book_genre (book_id, genre_id) VALUES ($book_id, $gid)");
    }

    // PDF UPLOAD
    if(!empty($_FILES['pdf']['name'])){
        $pdf_name = time().'_'.basename($_FILES['pdf']['name']);
        $pdf_tmp = $_FILES['pdf']['tmp_name'];
        move_uploaded_file($pdf_tmp, "Uploads/".$pdf_name);
        mysqli_query($conn, "UPDATE book SET pdflink='$pdf_name' WHERE book_id=$book_id");
    }

    // IMAGE UPLOAD
    if(!empty($_FILES['image']['name'])){
        $image_name = time().'_'.basename($_FILES['image']['name']);
        $image_tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($image_tmp, "Uploads/".$image_name);
        mysqli_query($conn, "INSERT INTO image (book_id, image_name) VALUES ($book_id, '$image_name')");
    }

    header("Location: displaybooks_db.php");
    exit;
}
?>