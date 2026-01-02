<?php
header('Content-Type: application/json');
include('../db_connect.php');

$data = json_decode(file_get_contents("php://input"), true);

// Check required fields
if(isset($data['username'], $data['password'], $data['email'], $data['phone'], $data['address'], $data['usertype'])) {

    $username = $conn->real_escape_string($data['username']);
    $password = $conn->real_escape_string($data['password']);
    $email = $conn->real_escape_string($data['email']);
    $phone = $conn->real_escape_string($data['phone']);
    $address = $conn->real_escape_string($data['address']);
    $usertype = $conn->real_escape_string($data['usertype']); // normal or premium

    // Check if username or email already exists
    $check = $conn->query("SELECT * FROM users WHERE username='$username' OR email='$email'");
    if($check->num_rows > 0){
        echo json_encode(["status"=>"error","message"=>"Username or email already exists"]);
        exit;
    }

    // Insert new user
    $sql = "INSERT INTO users (username, password, email, phone, address, usertype, created_at) 
            VALUES ('$username','$password','$email','$phone','$address','$usertype',NOW())";

    if($conn->query($sql)){
        echo json_encode(["status"=>"success","message"=>"User registered successfully"]);
    } else {
        echo json_encode(["status"=>"error","message"=>"Registration failed: ".$conn->error]);
    }

} else {
    echo json_encode(["status"=>"error","message"=>"All fields are required"]);
}
?>
