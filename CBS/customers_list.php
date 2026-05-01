<?php
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Customers List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Customers List</h2>
    <table class="table table-bordered">
        <thead><tr><th>ID</th><th>Name</th><th>CNIC</th><th>Contact</th></tr></thead>
        <tbody>
        <?php
        $stmt = $pdo->query("SELECT * FROM customers");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr><td>{$row['customer_id']}</td><td>{$row['name']}</td><td>{$row['cnic']}</td><td>{$row['contact']}</td></tr>";
        }
        ?>
        </tbody>
    </table>
</body>
</html>