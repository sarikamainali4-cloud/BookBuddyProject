<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role']!=='admin') {
    header("Location: ../login.php"); exit();
}

$conn = new mysqli("localhost","root","","bookbuddydb");
if ($conn->connect_error) die("DB Error");

// Fetch users: admin → premium → normal
$users = $conn->query("
    SELECT * FROM users 
    ORDER BY FIELD(role,'admin') DESC, FIELD(user_type,'premium','normal')
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>User Details</title>
    <style>
        body {
            margin: 0;
            padding: 20px;
            font-family: "Segoe UI", Arial, sans-serif;
            background-color: #fff8e7; /* Cream background like Add Genre */
        }
        h1, h2 {
            margin: 0 0 15px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ccc;
        }
        th {
            background-color: #f4e1c1;
        }
    </style>
</head>
<body>

<h1>Welcome, <?= htmlspecialchars($_SESSION['username']); ?>!</h1>
<h2>User Details</h2>

<table>
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Address</th>
    <th>User Type</th>
</tr>

<?php
if ($users && $users->num_rows>0) {
    while($u = $users->fetch_assoc()) {
        $type = strtolower(trim($u['user_type']));
        // Row colors
        $color = ($u['role']=='admin') ? '#f8d7da' : (($type=='premium') ? '#d4edda' : '#d0e7ff');
        echo "<tr style='background:$color;'>
                <td>{$u['id']}</td>
                <td>{$u['username']}</td>
                <td>{$u['email']}</td>
                <td>{$u['phone']}</td>
                <td>{$u['address']}</td>
                <td>{$u['user_type']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No users found</td></tr>";
}
?>
</table>
</body>
</html>
