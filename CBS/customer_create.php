<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $cnic = $_POST['cnic'];
    $contact = $_POST['contact'];

    try {
        $pdo->beginTransaction();  // Start transaction
        $stmt = $pdo->prepare("INSERT INTO customers (name, cnic, contact) VALUES (?, ?, ?)");
        $stmt->execute([$name, $cnic, $contact]);
        $pdo->commit();  // Commit if successful

        // Log to audit
        $pdo->exec("INSERT INTO audit_logs (operation, table_affected, user) VALUES ('INSERT', 'customers', 'admin')");

        echo "Customer added successfully!";
    } catch (Exception $e) {
        $pdo->rollBack();  // Rollback on error
        echo "Error: " . $e->getMessage();
    }
}
?>