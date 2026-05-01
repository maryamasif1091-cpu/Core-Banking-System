<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hardcoded for demo
    if ($username == 'admin' && $password == 'password') {
        $_SESSION['user'] = 'admin';
        header('Location: index.php');
    } else {
        echo "Invalid login!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2>Login</h2>
    <form method="POST">
        <div class="mb-3"><input type="text" class="form-control" name="username" placeholder="Username" required></div>
        <div class="mb-3"><input type="password" class="form-control" name="password" placeholder="Password" required></div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
</body>
</html>