<?php
session_start();

// Database connection
$conn = mysqli_connect('localhost', 'root', '', 'bookbuddydb');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch payment details with book title (optional)
$sql = "SELECT p.payment_id, p.user_id, p.admin_id, 
               b.title AS book_title, 
               p.method, p.payment_status, p.time, p.amount
        FROM payment p
        LEFT JOIN book b ON p.book_id = b.book_id
        ORDER BY p.payment_id DESC";

$result = mysqli_query($conn, $sql);
$payments = mysqli_fetch_all($result, MYSQLI_ASSOC);

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Details - Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f5f5f5;
            font-family: Arial, sans-serif;
        }
        h2 {
            margin-top: 20px;
            color: #5c3d2e;
        }
        table {
            background-color: #fff;
        }
        th, td {
            vertical-align: middle !important;
        }
        .btn-back {
            background-color: #8b4513;
            color: #fff;
        }
        .btn-back:hover {
            background-color: #5c3d2e;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <a href="admindashboard.php" class="btn btn-back mb-3">← Back</a>
    <h2>Payment Details</h2>

    <?php if (count($payments) > 0): ?>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Payment ID</th>
                <th>User ID</th>
                <th>Admin ID</th>
                <th>Book</th>
                <th>Method</th>
                <th>Status</th>
                <th>Time</th>
                <th>Amount (Rs.)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($payments as $p): ?>
                <tr>
                    <td><?php echo $p['payment_id']; ?></td>
                    <td><?php echo $p['user_id']; ?></td>
                    <td><?php echo $p['admin_id']; ?></td>
                    <td><?php echo !empty($p['book_title']) ? htmlspecialchars($p['book_title']) : 'N/A'; ?></td>
                    <td><?php echo htmlspecialchars($p['method']); ?></td>
                    <td><?php echo htmlspecialchars($p['payment_status']); ?></td>
                    <td><?php echo $p['time']; ?></td>
                    <td><?php echo number_format($p['amount'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No payment records found.</p>
    <?php endif; ?>
</div>
</body>
</html>
