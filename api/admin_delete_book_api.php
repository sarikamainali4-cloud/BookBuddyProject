<?php
header('Content-Type: application/json');
include('../db_connect.php');

// Get POST data
$data = json_decode(file_get_contents("php://input"), true);

if(isset($data['book_id'])) {
    $book_id = $conn->real_escape_string($data['book_id']);

    // Optional: Delete book image from uploads folder
    $sql_img = "SELECT image FROM books WHERE id='$book_id'";
    $result_img = $conn->query($sql_img);
    if($result_img->num_rows > 0){
        $row = $result_img->fetch_assoc();
        if(!empty($row['image']) && file_exists("../uploads/".$row['image'])){
            unlink("../uploads/".$row['image']);
        }
    }

    // Delete book from database
    $sql = "DELETE FROM books WHERE id='$book_id'";
    if($conn->query($sql)){
        echo json_encode(["status" => "success", "message" => "Book deleted successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Database error: ".$conn->error]);
    }

} else {
    echo json_encode(["status" => "error", "message" => "Book ID required"]);
}
?>
