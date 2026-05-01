<?php
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $from_account = $_POST['from_account'];
    $to_account = $_POST['to_account'];
    $amount = $_POST['amount'];
    // $amount = $_POST['amount'];

// Server-side validation
if (!is_numeric($amount) || $amount <= 0) {
    echo "Error: Amount must be greater than 0";
    exit;
}

    try {
        $pdo->beginTransaction();

        // Check sender balance
        $stmt_check = $pdo->prepare("SELECT balance FROM accounts WHERE account_no = ?");
        $stmt_check->execute([$from_account]);
        $balance = $stmt_check->fetchColumn();

        if ($balance < $amount) {
            throw new Exception("Insufficient balance in sender account");
        }

        // Debit sender
        $stmt_debit = $pdo->prepare("UPDATE accounts SET balance = balance - ? WHERE account_no = ?");
        $stmt_debit->execute([$amount, $from_account]);

        // Credit receiver
        $stmt_credit = $pdo->prepare("UPDATE accounts SET balance = balance + ? WHERE account_no = ?");
        $stmt_credit->execute([$amount, $to_account]);

        // Insert transaction
        $stmt_trans = $pdo->prepare("INSERT INTO transactions (from_account, to_account, amount, type) VALUES (?, ?, ?, 'Transfer')");
        $stmt_trans->execute([$from_account, $to_account, $amount]);

        $pdo->commit();

        // Audit log
        $pdo->exec("INSERT INTO audit_logs (operation, table_affected, user) VALUES ('UPDATE', 'accounts', 'admin')");

        echo "Transfer successful!";
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Transfer failed: " . $e->getMessage();
    }
}
?>