
<?php
require_once __DIR__ . '/config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_center'])) {

    $id = $_POST['id'] ?? '';

    try {
        $stmt = $pdo->prepare("DELETE FROM items WHERE id = :id");
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount() > 0) {
            $message = "Center deleted successfully!";
        } else {
            $message = "Center not found.";
        }

    } catch (PDOException $error) {
        $message = "Error deleting center. It may have related reviews.";
    }
}

$centers = $pdo->query("SELECT id, name, city FROM items ORDER BY id")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="images/inspection-mark.svg">
    <title>Delete Center</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="admin-page">

    <header class="site-header">
    <a class="brand" href="index.html" aria-label="Riyadh Inspection Directory home"><img class="brand-mark" src="images/inspection-mark.svg" alt=""><span class="brand-name">Riyadh Inspection Directory</span></a>
    <nav class="admin-nav">
        <a href="admin-panel.php">Dashboard</a>
        <a href="add-center.php">Add Item</a>
        <a href="edit-center.php">Edit Item</a>
        <a href="delete-center.php" class="active">Delete Item</a>
        <a href="admin-logout.php">Logout</a>
    </nav>
</header>

    <main class="admin-content">

        <h1>Delete Inspection Center</h1>
        <p>Select the center you want to delete.</p>

        <?php if ($message !== ''): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form class="admin-form" method="POST" action="delete-center.php"
              onsubmit="return confirm('Are you sure you want to delete this center?');">

            <label for="id">Select Center:</label>

            <select name="id" id="id" required>
                <option value="">Choose a center</option>

                <?php foreach ($centers as $center): ?>
                    <option value="<?= htmlspecialchars((string)$center['id']) ?>">
                        <?= htmlspecialchars($center['name']) ?>
                        - <?= htmlspecialchars($center['city']) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <button class="button" type="submit" name="delete_center">
                Delete Center
            </button>

        </form>

    </main>

</body>
</html>
