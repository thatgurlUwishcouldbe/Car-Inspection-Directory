<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin-login.php');
    exit;
}

require 'config.php';

$stmt = $pdo->query("SELECT COUNT(*) FROM items");
$totalCenters = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="admin-page">

    <nav class="admin-nav">
        <a href="admin-panel.php" class="active">Dashboard</a>
        <a href="add-center.php">Add Item</a>
        <a href="edit-center.php">Edit Item</a>
        <a href="delete-center.php">Delete Item</a>
        <a href="admin-logout.php">Logout</a>
    </nav>

    <main class="admin-content">

        <h1>Admin Dashboard</h1>

        <p>Welcome to the Vehicle Inspection Centers Management Panel.</p>

        <div class="dashboard-stats">
            <h2>Total Centers</h2>
            <p><?= htmlspecialchars((string)$totalCenters) ?></p>
        </div>

        <section class="admin-welcome">
            <h2>Manage Your Website</h2>
            <p>
                Use the navigation menu to add, edit,
                or delete inspection centers.
            </p>
        </section>

    </main>

</body>
</html>
