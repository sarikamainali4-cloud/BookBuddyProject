<?php
header('Content-Type: application/json');
include('../db_connect.php');

$sql = "SELECT id, username, email, created_at FROM users ORDER BY id DESC";
$result = $conn->query($sql);

$users = [];
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $users[] = $row;
    }
}

echo json_encode(["status"=>"success","users"=>$users]);
?>
