
<?php
require_once __DIR__ . '/config.php';

$message = '';
$selectedCenter = null;

$centers = $pdo->query("SELECT id, name FROM items ORDER BY id")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_center'])) {

    $id = $_POST['id'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = $_POST['category_id'] ?? '';
    $city = trim($_POST['city'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    try {
        $sql = "UPDATE items
                SET name = :name,
                    description = :description,
                    category_id = :category_id,
                    city = :city,
                    address = :address,
                    phone = :phone
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':category_id' => $category_id,
            ':city' => $city,
            ':address' => $address,
            ':phone' => $phone,
            ':id' => $id
        ]);

        $message = "Center updated successfully!";

        $selectedCenter = $pdo->prepare("SELECT * FROM items WHERE id = ?");
        $selectedCenter->execute([$id]);
        $selectedCenter = $selectedCenter->fetch();

    } catch (PDOException $error) {
        $message = "Error updating center.";
    }
}

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $selectedCenter = $stmt->fetch();
}

$categories = $pdo->query("SELECT id, name FROM categories")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Center</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="admin-page">

    <nav class="admin-nav">
        <a href="admin-panel.php">Dashboard</a>
        <a href="add-center.php">Add Item</a>
        <a href="edit-center.php" class="active">Edit Item</a>
        <a href="delete-center.php">Delete Item</a>
        <a href="admin-logout.php">Logout</a>
    </nav>

    <main class="admin-content">

        <h1>Edit Inspection Center</h1>
        <p>Select a center and update its information.</p>

        <?php if ($message !== ''): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form class="admin-form" method="GET" action="edit-center.php">
            <label for="center_id">Select Center:</label>

            <select name="id" id="center_id" required>
                <option value="">Choose a center</option>

                <?php foreach ($centers as $center): ?>
                    <option value="<?= htmlspecialchars((string)$center['id']) ?>"
                        <?= (isset($_GET['id']) && $_GET['id'] == $center['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($center['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button class="button" type="submit">Select Center</button>
        </form>

        <?php if ($selectedCenter): ?>

            <form class="admin-form" method="POST" action="edit-center.php">

                <input type="hidden" name="id"
                    value="<?= htmlspecialchars((string)$selectedCenter['id']) ?>">

                <label for="name">Center Name:</label>
                <input type="text" id="name" name="name"
                    value="<?= htmlspecialchars($selectedCenter['name']) ?>" required>

                <label for="description">Description:</label>
                <textarea id="description" name="description" required><?= htmlspecialchars($selectedCenter['description']) ?></textarea>

                <label for="category_id">Category:</label>
                <select name="category_id" id="category_id" required>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= htmlspecialchars((string)$category['id']) ?>"
                            <?= $selectedCenter['category_id'] == $category['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="city">City:</label>
                <input type="text" id="city" name="city"
                    value="<?= htmlspecialchars($selectedCenter['city']) ?>" required>

                <label for="address">Address:</label>
                <input type="text" id="address" name="address"
                    value="<?= htmlspecialchars($selectedCenter['address'] ?? '') ?>">

                <label for="phone">Phone:</label>
                <input type="text" id="phone" name="phone"
                    value="<?= htmlspecialchars($selectedCenter['phone'] ?? '') ?>">

                <button class="button" type="submit" name="update_center">
                    Save Changes
                </button>

            </form>

        <?php elseif (isset($_GET['id'])): ?>
            <p>Center not found.</p>
        <?php endif; ?>

    </main>

</body>
</html>
