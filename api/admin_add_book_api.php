<?php
header('Content-Type: application/json');
include('../db_connect.php');

// Check if POST request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get POST data
    $data = json_decode(file_get_contents("php://input"), true);

    if(isset($data['title']) && isset($data['author']) && isset($data['genre']) && isset($data['price'])) {

        $title = $conn->real_escape_string($data['title']);
        $author = $conn->real_escape_string($data['author']);
        $genre = $conn->real_escape_string($data['genre']);
        $price = $conn->real_escape_string($data['price']);
        $description = isset($data['description']) ? $conn->real_escape_string($data['description']) : '';

        // Handle image upload (optional)
        $image_name = "";
        if(isset($data['image'])) {
            $image_data = $data['image']; // Base64 image string
            $image_name = time() . '.png';
            $image_path = "../uploads/" . $image_name;

            // Decode and save image
            file_put_contents($image_path, base64_decode($image_data));
        }

        // Insert into books table
        $sql = "INSERT INTO books (title, author, genre, price, description, image) 
                VALUES ('$title', '$author', '$genre', '$price', '$description', '$image_name')";

        if($conn->query($sql)) {
            echo json_encode(["status" => "success", "message" => "Book added successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
        }

    } else {
        echo json_encode(["status" => "error", "message" => "Required fields missing"]);
    }

} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
?>
