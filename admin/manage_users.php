<?php
session_start();

// Admin session check
if (!isset($_SESSION["user_id"]) || !isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: ../login.php");
    exit();
}

// Connect to database
$conn = mysqli_connect('localhost', 'root', '', 'bookbuddydb');
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users</title>
    <style>
        body {
            background-color: #ADD8E6; /* Light blue background */
            font-family: Arial, sans-serif;
        }

        h2 {
            text-align: center; /* Center title */
            margin-top: 20px;
            color: #000;
        }

        /* Permanent row highlights */
        .row-admin    { background-color: #FFB3B3; color: #000; font-weight: bold; }   /* Light red */
        .row-premium  { background-color: #B3FFB3; color: #000; font-weight: bold; }   /* Light green */
        .row-normal   { background-color: #FFFFB3; color: #000; font-weight: bold; }   /* Light yellow */

        /* Table styling */
        table {
            width: 90%;
            margin: 20px auto; /* Center table */
            border-collapse: collapse;
        }

        th, td {
            text-align: center;
            padding: 10px;
            border: 1px solid #ddd;
        }

        tr:hover td { background-color: inherit; }
    </style>
</head>
<body>
    <h2>Manage Users</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th>Subscription</th>
                <th>User Type</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Sort admins first, then premium, then normal
            $sql = "SELECT * FROM users 
                    ORDER BY 
                        CASE 
                            WHEN role='admin' THEN 1
                            WHEN user_type='premium' THEN 2
                            ELSE 3
                        END, id ASC";
            $result = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
                // Determine row class
                if ($row['role'] === 'admin') {
                    $rowClass = 'row-admin';
                } elseif (!empty($row['user_type']) && strtolower($row['user_type']) === 'premium') {
                    $rowClass = 'row-premium';
                } else {
                    $rowClass = 'row-normal';
                }

                // Safely get subscription value
                $subscription = isset($row['subscription_status']) ? $row['subscription_status'] : '';


                echo "<tr class='{$rowClass}'>";
                echo "<td>{$row['id']}</td>";
                echo "<td>{$row['username']}</td>";
                echo "<td>{$row['email']}</td>";
                echo "<td>{$row['phone']}</td>";
                echo "<td>{$row['role']}</td>";
                echo "<td>{$subscription}</td>";
                echo "<td>{$row['user_type']}</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
