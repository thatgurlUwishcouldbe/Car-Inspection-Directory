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

$values = [
    'name' => '',
    'description' => '',
    'city' => 'Riyadh',
    'address' => '',
    'phone' => '920014531',
    'logo' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $default) {
        $values[$field] = trim($_POST[$field] ?? $default);
    }

    $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);

    if (
        $values['name'] === '' ||
        $values['description'] === '' ||
        $values['city'] === '' ||
        $values['address'] === '' ||
        $values['logo'] === '' ||
        !$categoryId ||
        $categoryId < 1
    ) {
        $message = 'Please complete all required fields.';
    } else {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO items
                    (name, logo, description, category_id, city, address, phone)
                 VALUES
                    (?, ?, ?, ?, ?, ?, ?)'
            );

            $stmt->execute([
                $values['name'],
                $values['logo'],
                $values['description'],
                $categoryId,
                $values['city'],
                $values['address'],
                $values['phone']
            ]);

            header('Location: admin-panel.php');
            exit;
        } catch (PDOException $error) {
            $message = 'Could not add the center. Check that its name is not already in use.';
        }
    }
}

$categories = $pdo->query(
    'SELECT id, name FROM categories ORDER BY name'
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="images/inspection-mark.svg">
    <title>Add Center | Riyadh Inspection Directory</title>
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
            <a href="add-center.php" class="active">Add Item</a>
            <a href="edit-center.php">Edit Item</a>
            <a href="delete-center.php">Delete Item</a>
            <a href="admin-logout.php">Logout</a>
        </nav>
    </header>

    <main class="admin-content">
        <h1>Add New Inspection Center</h1>

        <?php if ($message !== ''): ?>
            <p class="error-message"><?= e($message) ?></p>
        <?php endif; ?>

        <form method="post" action="add-center.php" class="admin-form">
            <label for="name">Center Name *</label>
            <input
                type="text"
                id="name"
                name="name"
                required
                value="<?= e($values['name']) ?>"
            >

            <label for="description">Description *</label>
            <textarea
                id="description"
                name="description"
                required
            ><?= e($values['description']) ?></textarea>

            <label for="city">City *</label>
            <input
                type="text"
                id="city"
                name="city"
                required
                value="<?= e($values['city']) ?>"
            >

            <label for="address">Address *</label>
            <input
                type="text"
                id="address"
                name="address"
                required
                value="<?= e($values['address']) ?>"
            >

            <label for="phone">Phone</label>
            <input
                type="text"
                id="phone"
                name="phone"
                value="<?= e($values['phone']) ?>"
            >

            <label for="logo">Center Image Path *</label>
            <input
                type="text"
                id="logo"
                name="logo"
                placeholder="images/center.jpg"
                required
                value="<?= e($values['logo']) ?>"
            >

            <label for="category_id">Category *</label>
            <select id="category_id" name="category_id" required>
                <option value="">Select Category</option>

                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= (int)$category['id'] ?>"
                        <?= (($_POST['category_id'] ?? '') == $category['id']) ? 'selected' : '' ?>
                    >
                        <?= e($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="button">Add Center</button>
            <a href="admin-panel.php" class="button">Back to Dashboard</a>
        </form>
    </main>

    <footer>
        <p>IT1390 University Project — Riyadh Inspection Directory</p>
    </footer>
</body>
</html>