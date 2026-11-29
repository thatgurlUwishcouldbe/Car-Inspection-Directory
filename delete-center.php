
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin-login.php');
    exit;
}

require_once __DIR__ . '/config.php';

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_center'])) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if (!$id || $id < 1) {
        $message = 'Please select a valid center.';
    } else {
        try {
            $stmt = $pdo->prepare('DELETE FROM items WHERE id = ?');
            $stmt->execute([$id]);

            if ($stmt->rowCount() > 0) {
                $success = true;
            } else {
                $message = 'Center not found.';
            }
        } catch (PDOException $error) {
            $message = 'Could not delete the center.';
        }
    }
}

$centers = $pdo->query(
    'SELECT id, name, city FROM items ORDER BY id'
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="images/inspection-mark.svg">
    <title>Delete Center | Riyadh Inspection Directory</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="admin-page">

    <header class="site-header">
        <a class="brand" href="index.html" aria-label="Riyadh Inspection Directory home">
            <img class="brand-mark" src="images/inspection-mark.svg" alt="">
            <span class="brand-name">Riyadh Inspection Directory</span>
        </a>

        <nav class="admin-nav" aria-label="Admin navigation">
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
            <p><?= e($message) ?></p>
        <?php endif; ?>

        <?php if ($centers): ?>

            <form
                class="admin-form"
                method="post"
                action="delete-center.php"
                onsubmit="return confirm('Are you sure you want to delete this center?');"
            >

                <label for="id">Select Center:</label>

                <select name="id" id="id" required>
                    <option value="">Choose a center</option>

                    <?php foreach ($centers as $center): ?>
                        <option value="<?= (int)$center['id'] ?>">
                            <?= e($center['name']) ?> — <?= e($center['city']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <button class="button" type="submit" name="delete_center">
                    Delete Center
                </button>

            </form>

        <?php else: ?>

            <p>There are no centers to delete.</p>

        <?php endif; ?>

    </main>

    <footer>
        <p>IT1390 University Project — Riyadh Inspection Directory</p>
    </footer>

    <?php if ($success): ?>
        <script>
            alert("Center deleted successfully!");
            window.location.href = "admin-panel.php";
        </script>
    <?php endif; ?>

</body>
</html>
