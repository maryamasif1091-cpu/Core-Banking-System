<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Bank App - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .dashboard-card {border-radius:18px;padding:30px;text-align:center;transition:.3s;height:160px;display:flex;flex-direction:column;justify-content:center;box-shadow:0 8px 30px rgba(30,136,229,.15)}
        .dashboard-card:hover {transform:translateY(-10px);box-shadow:0 20px 40px rgba(30,136,229,.25)}
        .icon {font-size:3rem;margin-bottom:15px;background:linear-gradient(135deg,#1e88e5,#42a5f5);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold fs-4" href="index.php">
                <i class="fas fa-university me-2"></i> Smart Bank App
            </a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="text-center mb-5">
            <p class="text-muted lead">Manage your banking operations with ease</p>
        </div>

        <div class="row g-4">

            <!-- Customer Management -->
            <div class="col-md-4">
                <div class="card dashboard-card">
                    <i class="fas fa-users icon"></i>
                    <h5 class="fw-bold">Customer Management</h5>
                    <div class="mt-3">
                        <a href="customer_create.html" class="btn btn-outline-primary btn-sm me-2">Add Customer</a>
                        <a href="customers_list.php" class="btn btn-primary btn-sm">View All</a>
                    </div>
                </div>
            </div>

            <!-- Account Management -->
            <div class="col-md-4">
                <div class="card dashboard-card">
                    <i class="fas fa-credit-card icon"></i>
                    <h5 class="fw-bold">Account Management</h5>
                    <div class="mt-3">
                        <a href="account_create.html" class="btn btn-outline-success btn-sm me-2">Add Account</a>
                        <a href="accounts_list.php" class="btn btn-success btn-sm">View All</a>
                    </div>
                </div>
            </div>

            <!-- Transactions -->
            <div class="col-md-4">
                <div class="card dashboard-card">
                    <i class="fas fa-exchange-alt icon"></i>
                    <h5 class="fw-bold">Transactions</h5>
                    <div class="mt-3">
                        <a href="deposit.html" class="btn btn-info btn-sm me-2">Deposit</a>
                        <a href="withdrawal.html" class="btn btn-warning btn-sm me-2">Withdraw</a>
                        <a href="transfer.html" class="btn btn-danger btn-sm">Transfer</a>
                    </div>
                </div>
            </div>

            <!-- Audit Logs -->
            <div class="col-md-4 mx-auto">
                <div class="card dashboard-card">
                    <i class="fas fa-file-alt icon"></i>
                    <h5 class="fw-bold">Audit Logs</h5>
                    <div class="mt-3">
                        <a href="audit_logs.php" class="btn btn-secondary btn-sm">View Logs</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>