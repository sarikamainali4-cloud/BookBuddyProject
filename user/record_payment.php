<?php
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit();
}

$conn = new mysqli('localhost','root','','bookbuddydb');
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Ensure required fields
$required = ['user_id','book_id','admin_id','amount','payment_method','payment_status','payment_intent_id'];
foreach($required as $field){
    if(!isset($data[$field])) {
        echo json_encode(['success'=>false,'message'=>"Missing $field"]);
        exit();
    }
}

$stmt = $conn->prepare("INSERT INTO payment (user_id, book_id, admin_id, amount, payment_method, payment_status, payment_intent_id, purchase_date) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
$stmt->bind_param(
    "iiissss",
    $data['user_id'],
    $data['book_id'],
    $data['admin_id'],
    $data['amount'],
    $data['payment_method'],
    $data['payment_status'],
    $data['payment_intent_id']
);

if ($stmt->execute()) {
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false, 'message'=>$stmt->error]);
}
?>
