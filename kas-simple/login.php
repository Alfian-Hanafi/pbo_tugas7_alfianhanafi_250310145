<?php
require_once __DIR__ . '/config.php';

$auth = new Auth();
if ($auth->check()) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($auth->login($_POST['username'] ?? '', $_POST['password'] ?? '')) {
        header('Location: index.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Kas Sederhana</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="login">
<div class="kartu kotak-login">
    <h2>Kas Sederhana</h2>
    <?php if ($error !== ''): ?>
        <div class="pesan error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <label>Username <input type="text" name="username" required autofocus></label>
        <label>Password <input type="password" name="password" required></label>
        <button type="submit">Masuk</button>
    </form>
    <p class="catatan">admin / admin123 &nbsp;|&nbsp; user / user123</p>
</div>
</body>
</html>
