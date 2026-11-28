<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin-login.php');
    exit;
}

require 'config.php';

$stmt = $pdo->query("SELECT COUNT(*) FROM items");
$totalCenters = $stmt->fetchColumn();
$centers = $pdo->query(
    "SELECT name, city, address, phone FROM items ORDER BY id DESC"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="images/inspection-mark.svg">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="admin-page">

   <header class="site-header">
    <a class="brand" href="index.html" aria-label="Riyadh Inspection Directory home"><img class="brand-mark" src="images/inspection-mark.svg" alt=""><span class="brand-name">Riyadh Inspection Directory</span></a>

    <nav aria-label="Admin navigation">
        <a href="admin-panel.php">Dashboard</a>
        <a href="add-center.php">Add Item</a>
        <a href="edit-center.php">Edit Item</a>
        <a href="delete-center.php">Delete Item</a>
        <a href="admin-logout.php">Logout</a>
    </nav>
</header>

    <main class="admin-content">

        <h1>Admin Dashboard</h1>

        <p>Welcome to the Vehicle Inspection Centers Management Panel.</p>

        <div class="dashboard-stats">
            <h2>Total Centers</h2>
            <p><?= htmlspecialchars((string)$totalCenters) ?></p>
        </div>
        <section class="centers-section">
    <h2>Inspection Centers</h2>

    <table>
        <thead>
            <tr>
                <th>Center Name</th>
              
                <th>Address</th>
                <th>Phone</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($centers as $center): ?>
                <tr>
                    <td><?= htmlspecialchars($center['name']) ?></td>
                    <td><?= htmlspecialchars($center['address']) ?></td>
                    <td><?= htmlspecialchars($center['phone'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

        

    </main>
<footer>
        <p>IT1390 University Project — Riyadh Inspection Directory</p>
    </footer>
</body>
</html>
