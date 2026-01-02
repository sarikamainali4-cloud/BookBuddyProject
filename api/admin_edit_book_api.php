<?php
header('Content-Type: application/json');
include('../db_connect.php');

$data = json_decode(file_get_contents("php://input"), true);

if(isset($data['id']) && isset($data['title']) && isset($data['author']) && isset($data['genre']) && isset($data['price'])){
    
    $id = $data['id'];
    $title = $conn->real_escape_string($data['title']);
    $author = $conn->real_escape_string($data['author']);
    $genre = $conn->real_escape_string($data['genre']);
    $price = $conn->real_escape_string($data['price']);
    $description = isset($data['description']) ? $conn->real_escape_string($data['description']) : '';

    // Check if image is provided
    if(isset($data['image'])){
        // Get old image
        $stmt_img = $conn->prepare("SELECT image FROM books WHERE id=?");
        $stmt_img->bind_param("i", $id);
        $stmt_img->execute();
        $res_img = $stmt_img->get_result();
        $row = $res_img->fetch_assoc();

        // Delete old image if exists
        if(!empty($row['image']) && file_exists("../uploads/".$row['image'])){
            unlink("../uploads/".$row['image']);
        }

        // Save new image
        $image_name = time() . '.png';
        file_put_contents("../uploads/".$image_name, base64_decode($data['image']));

        // Update with image
        $sql = "UPDATE books SET title=?, author=?, genre=?, price=?, description=?, image=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssi", $title, $author, $genre, $price, $description, $image_name, $id);
    } else {
        // Update without image
        $sql = "UPDATE books SET title=?, author=?, genre=?, price=?, description=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $title, $author, $genre, $price, $description, $id);
    }

    if($stmt->execute()){
        echo json_encode(["status"=>"success","message"=>"Book updated successfully"]);
    } else {
        echo json_encode(["status"=>"error","message"=>"Failed to update: ".$conn->error]);
    }

} else {
    echo json_encode(["status"=>"error","message"=>"Required fields missing"]);
}
?>
