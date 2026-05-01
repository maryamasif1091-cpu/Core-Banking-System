<?php
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Audit Logs</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Audit Logs</h2>
    <table class="table table-bordered">
        <thead><tr><th>Log ID</th><th>Operation</th><th>Table Affected</th><th>User</th><th>DateTime</th></tr></thead>
        <tbody>
        <?php
        $stmt = $pdo->query("SELECT * FROM audit_logs");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr><td>{$row['log_id']}</td><td>{$row['operation']}</td><td>{$row['table_affected']}</td><td>{$row['user']}</td><td>{$row['datetime']}</td></tr>";
        }
        ?>
        </tbody>
    </table>
</body>
</html>