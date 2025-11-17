<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

include('../db_connect.php');

// Fetch payment details
$payments = [];
$sql = "
    SELECT p.id AS payment_id,
           u.username AS user_name,
           p.method,
           p.status,
           p.created_at AS time,
           p.amount,
           p.plan_type,
           p.start_time,
           p.end_time
    FROM payments p
    LEFT JOIN users u ON p.user_id = u.id
    ORDER BY p.id DESC
";
if ($conn) {
    $res = $conn->query($sql);
    if ($res && $res->num_rows > 0) {
        while ($row = $res->fetch_assoc()) {
            $payments[] = $row;
        }
    }
}

// Dummy data if no records
if (empty($payments)) {
    $payments = [
        ['payment_id'=>'74','user_name'=>'Youshan','method'=>'Stripe','status'=>'Completed','time'=>'2025-05-06 17:21:58','amount'=>'455.00','plan_type'=>'Premium','start_time'=>'2025-05-06 17:21:58','end_time'=>'2025-06-06 17:21:58'],
        ['payment_id'=>'70','user_name'=>'Yogesh','method'=>'Stripe','status'=>'Completed','time'=>'2025-05-06 11:15:22','amount'=>'600.00','plan_type'=>'Basic','start_time'=>'2025-05-06 11:15:22','end_time'=>'2025-06-06 11:15:22'],
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment and Subscription Details</title>
<style>
  body {
    font-family: "Segoe UI", Arial, sans-serif;
    background-color: #fff8e7; /* cream background */
    margin: 0;
    padding: 20px;
  }

  .container {
    background-color: #fff;
    border-radius: 12px;
    padding: 20px 30px;
    max-width: 1000px;
    margin: 30px auto;
    box-shadow: 0 2px 15px rgba(0,0,0,0.1);
  }

  h1 {
    text-align: center;
    color: #4a148c;
    margin-bottom: 20px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
  }

  th, td {
    border: 1px solid #ccc;
    padding: 10px 12px;
    text-align: left;
  }

  th {
    background-color: #f4e1c1; /* soft cream header */
    color: #333;
  }

  tr:nth-child(even) {
    background-color: #f9f9f9;
  }

  tr:hover {
    background-color: #f1f1f1;
  }

  .status.completed {
    color: green;
    font-weight: bold;
  }

  .status.pending {
    color: orange;
    font-weight: bold;
  }
</style>
</head>
<body>
  <div class="container">
    <h1>Payment and Subscription Details</h1>

    <table>
      <thead>
        <tr>
          <th>Payment ID</th>
          <th>User</th>
          <th>Method</th>
          <th>Status</th>
          <th>Time</th>
          <th>Amount (Rs.)</th>
          <th>Plan Type</th>
          <th>Start Time</th>
          <th>End Time</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($payments as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['payment_id']); ?></td>
            <td><?= htmlspecialchars($p['user_name'] ?? 'N/A'); ?></td>
            <td><?= htmlspecialchars($p['method'] ?? 'N/A'); ?></td>
            <td class="status <?= strtolower($p['status']); ?>"><?= htmlspecialchars($p['status']); ?></td>
            <td><?= htmlspecialchars($p['time']); ?></td>
            <td><?= htmlspecialchars($p['amount']); ?></td>
            <td><?= htmlspecialchars($p['plan_type']); ?></td>
            <td><?= htmlspecialchars($p['start_time']); ?></td>
            <td><?= htmlspecialchars($p['end_time']); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
