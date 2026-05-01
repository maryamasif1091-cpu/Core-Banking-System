<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $customer_id = $_POST['customer_id'];
    $type = $_POST['type'];
    $balance = $_POST['balance'];
//$balance = $_POST['balance'];

if (!is_numeric($balance) || $balance < 0) {
    echo "Error: Initial balance cannot be negative";
    exit;
}

$balance = floatval($balance);
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("INSERT INTO accounts (customer_id, type, balance) VALUES (?, ?, ?)");
        $stmt->execute([$customer_id, $type, $balance]);
        $pdo->commit();

        $pdo->exec("INSERT INTO audit_logs (operation, table_affected, user) VALUES ('INSERT', 'accounts', 'admin')");

        echo "Account added successfully!";
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>