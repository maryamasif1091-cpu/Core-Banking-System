<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $account_no = $_POST['account_no'];
    $amount = $_POST['amount'];
    //$amount = $_POST['amount'];

// Server-side validation
if (!is_numeric($amount) || $amount <= 0) {
    echo "Error: Amount must be greater than 0";
    exit;
}

$amount = floatval($amount);  // Safe conversion

    try {
        $pdo->beginTransaction();

        // Check balance
        $stmt_check = $pdo->prepare("SELECT balance FROM accounts WHERE account_no = ?");
        $stmt_check->execute([$account_no]);
        $balance = $stmt_check->fetchColumn();

        if ($balance < $amount) {
            throw new Exception("Insufficient balance");
        }

        // Update balance
        $stmt = $pdo->prepare("UPDATE accounts SET balance = balance - ? WHERE account_no = ?");
        $stmt->execute([$amount, $account_no]);

        // Insert transaction
        $stmt_trans = $pdo->prepare("INSERT INTO transactions (from_account, amount, type) VALUES (?, ?, 'Withdrawal')");
        $stmt_trans->execute([$account_no, $amount]);

        $pdo->commit();

        // Audit log
        $pdo->exec("INSERT INTO audit_logs (operation, table_affected, user) VALUES ('UPDATE', 'accounts', 'admin')");

        echo "Withdrawal successful!";
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Withdrawal failed: " . $e->getMessage();
    }
}
?>