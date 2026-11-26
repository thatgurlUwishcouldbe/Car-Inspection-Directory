
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin-login.php');
    exit;
}
require 'config.php';

$stmt = $pdo->query("SELECT * FROM items ORDER BY id ASC");
$centers = $stmt->fetchAll();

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

    <h1>Admin Dashboard</h1>
    <a href="admin-logout.php" class="button">
    Logout
</a>

<p>Manage vehicle inspection centers</p>

<a href="add-center.php" class="button">
    + Add New Center
</a>
<div class="dashboard-stats">
    <h2>Total Centers</h2>
    <p><?= count($centers) ?></p>
</div>
<h2>Inspection Centers</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Center Name</th>
            <th>City</th>
            <th>Address</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>

<?php foreach ($centers as $center): ?>
    <tr>
        <td><?= htmlspecialchars($center['id']) ?></td>
        <td><?= htmlspecialchars($center['name']) ?></td>
        <td><?= htmlspecialchars($center['city']) ?></td>
        <td><?= htmlspecialchars($center['address'] ?? '') ?></td>
        <td>
            <a href="edit-center.php?id=<?= $center['id'] ?>">Edit</a>

<a href="delete-center.php?id=<?= $center['id'] ?>"
   onclick="return confirm('Are you sure you want to delete this center?')">
    Delete
</a>
        </td>
    </tr>
<?php endforeach; ?>
    </tbody>
</table>


</body>
</html>
