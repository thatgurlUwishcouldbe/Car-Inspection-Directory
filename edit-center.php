<?php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin-login.php");
    exit;
}

$message = '';
$success = false;
$selectedCenter = null;

$centers = $pdo->query("SELECT id, name FROM items ORDER BY id")->fetchAll();
$categories = $pdo->query("SELECT id, name FROM categories")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_center'])) {
    $id = $_POST['id'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category_id = $_POST['category_id'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    try {
        $stmt = $pdo->prepare("SELECT logo FROM items WHERE id = ?");
        $stmt->execute([$id]);
        $currentCenter = $stmt->fetch();

        if (!$currentCenter) {
            throw new Exception("Center not found.");
        }

        $logo = $currentCenter['logo'];

        if (isset($_FILES['logo']) && $_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['logo']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("Image upload failed.");
            }

            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $fileType = mime_content_type($_FILES['logo']['tmp_name']);

            if (!in_array($fileType, $allowedTypes, true)) {
                throw new Exception("Only JPG, PNG, and WEBP images are allowed.");
            }

            $uploadDirectory = __DIR__ . '/uploads/';

            if (!is_dir($uploadDirectory)) {
                mkdir($uploadDirectory, 0755, true);
            }

            $extensions = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            $fileName = bin2hex(random_bytes(16)) . '.' . $extensions[$fileType];
            $uploadPath = $uploadDirectory . $fileName;

            if (!move_uploaded_file($_FILES['logo']['tmp_name'], $uploadPath)) {
                throw new Exception("Could not save the uploaded image.");
            }

            $logo = 'uploads/' . $fileName;
        }

        $sql = "UPDATE items
                SET name = :name,
                    description = :description,
                    category_id = :category_id,
                    address = :address,
                    phone = :phone,
                    logo = :logo
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':category_id' => $category_id,
            ':address' => $address,
            ':phone' => $phone,
            ':logo' => $logo,
            ':id' => $id
        ]);

        $success = true;
    } catch (PDOException $error) {
        $message = "Error updating center.";
    } catch (Exception $error) {
        $message = $error->getMessage();
    }
}

if (!$success && isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $selectedCenter = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['update_center'])
    && !$success
) {
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([$_POST['id']]);
    $selectedCenter = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="images/inspection-mark.svg">
    <title>Edit Center | Riyadh Inspection Directory</title>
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
            <a href="edit-center.php" class="active">Edit Item</a>
            <a href="delete-center.php">Delete Item</a>
            <a href="admin-logout.php">Logout</a>
        </nav>
    </header>

    <main class="admin-content">
        <h1>Edit Inspection Center</h1>
        <p>Select a center and update its information.</p>

        <?php if ($message !== ''): ?>
            <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form class="admin-form" method="GET" action="edit-center.php">
            <label for="center_id">Select Center:</label>

            <select name="id" id="center_id" required>
                <option value="">Choose a center</option>

                <?php foreach ($centers as $center): ?>
                    <option
                        value="<?= htmlspecialchars((string)$center['id'], ENT_QUOTES, 'UTF-8') ?>"
                        <?= (isset($_GET['id']) && $_GET['id'] == $center['id']) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($center['name'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button class="button" type="submit">Select Center</button>
        </form>

        <?php if ($selectedCenter): ?>
            <form
                class="admin-form"
                method="POST"
                action="edit-center.php"
                enctype="multipart/form-data"
            >
                <input
                    type="hidden"
                    name="id"
                    value="<?= htmlspecialchars((string)$selectedCenter['id'], ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="name">Center Name:</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= htmlspecialchars($selectedCenter['name'], ENT_QUOTES, 'UTF-8') ?>"
                    required
                >

                <label for="description">Description:</label>
                <textarea id="description" name="description" required><?= htmlspecialchars($selectedCenter['description'], ENT_QUOTES, 'UTF-8') ?></textarea>

                <label for="category_id">Category:</label>
                <select name="category_id" id="category_id" required>
                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= htmlspecialchars((string)$category['id'], ENT_QUOTES, 'UTF-8') ?>"
                            <?= $selectedCenter['category_id'] == $category['id'] ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="address">Address:</label>
                <input
                    type="text"
                    id="address"
                    name="address"
                    value="<?= htmlspecialchars($selectedCenter['address'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="phone">Phone:</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="<?= htmlspecialchars($selectedCenter['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="logo">Center Image:</label>

                <?php if (!empty($selectedCenter['logo'])): ?>
                    <p>Current Image:</p>
                    <img
                        class="current-center-image"
                        src="<?= htmlspecialchars($selectedCenter['logo'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="Current center image"
                    >
                <?php endif; ?>

                <input
                    type="file"
                    id="logo"
                    name="logo"
                    accept="image/jpeg,image/png,image/webp"
                >

                <button class="button" type="submit" name="update_center">
                    Save Changes
                </button>
            </form>

        <?php elseif (isset($_GET['id'])): ?>
            <p>Center not found.</p>
        <?php endif; ?>

        <a class="button" href="admin-panel.php">Back to Dashboard</a>
    </main>

    <?php if ($success): ?>
        <script>
            alert("Center updated successfully!");
            window.location.href = "admin-panel.php";
        </script>
    <?php endif; ?>

    <footer>
        <p>IT1390 University Project — Riyadh Inspection Directory</p>
    </footer>
</body>
</html>