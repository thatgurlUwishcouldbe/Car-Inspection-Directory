<?php
session_start();
require_once __DIR__ . '/config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        'SELECT id, password FROM admins WHERE username = ?'
    );
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    // Supports hashed passwords or the plain-text passwords in the current seed.
    $valid = $admin && (
        password_verify($password, $admin['password']) ||
        $password === $admin['password']
    );

    if ($valid) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];

        header('Location: admin-panel.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="images/inspection-mark.svg">
    <title>Admin Login | Riyadh Inspection Directory</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-page">
    <header class="site-header">
        <a class="brand" href="index.html" aria-label="Riyadh Inspection Directory home">
            <img class="brand-mark" src="images/inspection-mark.svg" alt="">
            <span class="brand-name">Riyadh Inspection Directory</span>
        </a>

        <nav aria-label="Main navigation">
            <a href="index.html">Home</a>
            <a href="about.html">About</a>
            <a href="admin-login.php">Admin Login</a>
        </nav>
    </header>

    <main class="login-wrapper">
        <form class="login-card" method="post" action="admin-login.php">
            <p class="eyebrow">CONTROL PANEL</p>
            <h2>Admin Login</h2>

            <?php if ($error): ?>
                <p class="error-message">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button class="button" type="submit">Log In</button>
        </form>
    </main>

    <footer>
        <p>IT1390 University Project — Riyadh Inspection Directory</p>
    </footer>
</body>
</html>