<?php
session_start();

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect('localhost','root','','bookbuddydb');
if (!$conn) die("Database connection failed: " . mysqli_connect_error());

// Get book_id from GET
$book_id = isset($_GET['book_id']) ? intval($_GET['book_id']) : 0;
if($book_id <= 0){
    die("Invalid book ID.");
}

// Fetch book info
$sql = "SELECT title, price, admin_id, access_type FROM book WHERE book_id = $book_id LIMIT 1";
$res = mysqli_query($conn, $sql);
if(!$res || mysqli_num_rows($res) == 0){
    die("Book not found.");
}
$book = mysqli_fetch_assoc($res);

// Handle Manual Payment
if(isset($_POST['manual_pay']) || isset($_POST['esewa_pay'])){
    $user_id = $_SESSION['user_id'];
    $admin_id = $book['admin_id'];
    $amount = $book['price'];
    $method = isset($_POST['manual_pay']) ? "Manual" : "eSewa";
    $status = "Completed";

    $stmt = $conn->prepare("INSERT INTO payment (user_id, book_id, admin_id, amount, method, payment_status, time) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iiidss", $user_id, $book_id, $admin_id, $amount, $method, $status);
    
    if($stmt->execute()){
        // Save book_id in session for download
        $_SESSION['premium_book_id'] = $book_id;
        header("Location: payment-success.php");
        exit();
    } else {
        echo "Payment failed: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pay for <?php echo htmlspecialchars($book['title']); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9; /* light background */
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 450px;
            margin: 80px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            text-align: center;
        }

        .icon { font-size: 40px; margin-bottom: 10px; }

        h2 { margin-bottom: 10px; color: #333; }

        .price { font-size: 22px; font-weight: bold; color: #4CAF50; margin: 15px 0; }

        .btn {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .manual { background-color: #4CAF50; }
        .manual:hover { background-color: #43a047; }

        .esewa { background-color: #FF6F00; }
        .esewa:hover { background-color: #e65100; }

        .back { display: inline-block; margin-top: 15px; text-decoration: none; color: #555; font-size: 14px; }
        .back:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <div class="icon">📚</div>
    <h2>Buy "<?php echo htmlspecialchars($book['title']); ?>"</h2>
    <div class="price">₹<?php echo htmlspecialchars($book['price']); ?></div>

    <form method="post">
        <button type="submit" name="manual_pay" class="btn manual">💳 Pay Now (Manual)</button>
        <button type="submit" name="esewa_pay" class="btn esewa">📱 Pay with eSewa</button>
    </form>

    <a class="back" href="book_details.php?book_id=<?php echo $book_id; ?>">⬅ Back to Book Details</a>
</div>
</body>
</html>
