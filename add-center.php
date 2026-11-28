
<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin-login.php');
    exit;
}

require 'config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $logo = trim($_POST['logo'] ?? '');
    $category_id = (int) ($_POST['category_id'] ?? 0);

    if ($name && $city && $address && $category_id > 0) {
        $stmt = $pdo->prepare(
            "INSERT INTO items
            (name, logo, description, category_id, city, address, phone)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $name,
            $logo,
            $description,
            $category_id,
            $city,
            $address,
            $phone
        ]);

        header('Location: admin-panel.php');
        exit;
    } else {
        $message = 'Please fill in all required fields.';
    }
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="images/inspection-mark.svg">
    <title>Add New Center</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin-page">
    <header class="site-header">
    <a class="brand" href="index.html" aria-label="Riyadh Inspection Directory home"><img class="brand-mark" src="images/inspection-mark.svg" alt=""><span class="brand-name">Riyadh Inspection Directory</span></a>
    <nav class="admin-nav">
    <a href="admin-panel.php">Dashboard</a>
    <a href="add-center.php" class="active">Add Item</a>
    <a href="edit-center.php">Edit Item</a>
    <a href="delete-center.php">Delete Item</a>
    <a href="admin-logout.php">Logout</a>
</nav>
</header>

<main class="admin-content">

    <h1>Add New Inspection Center</h1>

<?php if ($message): ?>
    <p class="error-message"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

    <form method="POST" class="admin-form">

        <label>Center Name *</label>
        <input type="text" name="name" required>

        <label>Description</label>
        <textarea name="description"></textarea>

        <label>City *</label>
        <input type="text" name="city" required>

        <label>Address *</label>
        <input type="text" name="address" required>

        <label>Phone</label>
        <input type="text" name="phone">

        <label>Logo Image Path</label>
        <input type="text" name="logo" placeholder="images/center.jpg">

        <label>Category *</label>
        <select name="category_id" required>
            <option value="">Select Category</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>">
                    <?= htmlspecialchars($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>


      <button type="submit" class="button">Add Center</button>

    


    </form>

    <a href="admin-panel.php" class="button">Back to Dashboard</a>
</main>
 <p>IT1390 University Project — Riyadh Inspection Directory</p>
            </footer>
</body>
</html>
