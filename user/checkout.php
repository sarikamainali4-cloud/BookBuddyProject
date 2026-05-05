<?php
require 'vendor/autoload.php'; // Stripe PHP SDK
\Stripe\Stripe::setApiKey('sk_test_YOUR_SECRET_KEY');

$data = json_decode(file_get_contents('php://input'), true);
$book_id = $data['book_id'];
$admin_id = $data['admin_id'];

// Fetch book price from DB
$conn = new mysqli('localhost','root','','bookbuddydb');
$book = $conn->query("SELECT price FROM book WHERE book_id=$book_id")->fetch_assoc();

if (!$book) {
    echo json_encode(['success'=>false, 'message'=>'Book not found']);
    exit();
}

$amount = intval($book['price']) * 100; // convert to paisa

$paymentIntent = \Stripe\PaymentIntent::create([
    'amount' => $amount,
    'currency' => 'inr',
    'payment_method_types' => ['card'],
]);

echo json_encode([
    'success' => true,
    'clientSecret' => $paymentIntent->client_secret
]);
?>
