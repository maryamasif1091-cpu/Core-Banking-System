<?php
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Accounts List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Accounts List</h2>
    <table class="table table-bordered">
        <thead><tr><th>Account No</th><th>Customer Name</th><th>Type</th><th>Balance</th><th>Status</th></tr></thead>
        <tbody>
        <?php
        $stmt = $pdo->query("SELECT a.*, c.name FROM accounts a JOIN customers c ON a.customer_id = c.customer_id");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr><td>{$row['account_no']}</td><td>{$row['name']}</td><td>{$row['type']}</td><td>{$row['balance']}</td><td>{$row['status']}</td></tr>";
        }
        ?>
        </tbody>
    </table>
</body>
</html>