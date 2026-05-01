<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $account_no = $_POST['account_no'];
    $amount = $_POST['amount'];
// Server-side validation
if (!is_numeric($amount) || $amount <= 0) {
    echo "Error: Amount must be greater than 0";
    exit;
}

$amount = floatval($amount);  // Safe conversion
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare("UPDATE accounts SET balance = balance + ? WHERE account_no = ?");
        $stmt->execute([$amount, $account_no]);

        $stmt_trans = $pdo->prepare("INSERT INTO transactions (to_account, amount, type) VALUES (?, ?, 'Deposit')");
        $stmt_trans->execute([$account_no, $amount]);

        $pdo->commit();

        // Audit log
        $pdo->exec("INSERT INTO audit_logs (operation, table_affected, user) VALUES ('UPDATE', 'accounts', 'admin')");

        echo "Deposit successful!";
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Deposit failed: " . $e->getMessage();
    }
}
?>