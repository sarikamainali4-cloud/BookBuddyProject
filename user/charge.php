<?php
session_start();
require 'vendor/autoload.php';
header('Content-Type: application/json');

$conn = mysqli_connect('localhost', 'root', '', 'bookbuddydb');
if (!$conn) exit(json_encode(['success'=>false,'message'=>'DB connection failed']));

$data = json_decode(file_get_contents('php://input'), true);

$user_id = $_SESSION['user_id'] ?? null;
$book_id = intval($data['book_id'] ?? 0);
$stripeToken = $data['stripeToken'] ?? '';
$amount = intval($data['amount'] ?? 0);

if (!$user_id || !$stripeToken || !$book_id || !$amount) {
    exit(json_encode(['success'=>false,'message'=>'Invalid data']));
}

// Check if already paid
$check = mysqli_query($conn, "SELECT * FROM payment WHERE user_id=$user_id AND book_id=$book_id AND payment_status='Completed'");
if (mysqli_num_rows($check) > 0) exit(json_encode(['success'=>true,'message'=>'Already paid']));

$timestamp = date('Y-m-d H:i:s');

// Insert payment record
$sql = "INSERT INTO payment (method, payment_status, time, amount, user_id, book_id)
        VALUES ('Stripe','Completed','$timestamp',$amount,$user_id,$book_id)";

if (mysqli_query($conn,$sql)) {
    exit(json_encode(['success'=>true]));
} else {
    exit(json_encode(['success'=>false,'message'=>mysqli_error($conn)]));
}
?>
