<?php
require_once __DIR__ . '/config.php';

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$itemId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$itemId || $itemId < 1) {
    http_response_code(400);
    exit('A valid center ID is required.');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reviewerName = trim($_POST['reviewer_name'] ?? '');
    $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
    $reviewBody = trim($_POST['review_body'] ?? '');

    if ($reviewerName === '' || mb_strlen($reviewerName) > 100) {
        $errors[] = 'Please enter your name (up to 100 characters).';
    }

    if ($rating === false || $rating === null || $rating < 1 || $rating > 5) {
        $errors[] = 'Please choose a rating from 1 to 5.';
    }

    if ($reviewBody === '' || mb_strlen($reviewBody) > 2000) {
        $errors[] = 'Please write a review (up to 2000 characters).';
    }

    if (!$errors) {
        $insert = $pdo->prepare(
            'INSERT INTO reviews (item_id, name, body, rating)
             VALUES (?, ?, ?, ?)'
        );

        $insert->execute([
            $itemId,
            $reviewerName,
            $reviewBody,
            $rating
        ]);

        header('Location: center_details.php?id=' . $itemId . '#reviews');
        exit;
    }
}

$centerStatement = $pdo->prepare(
    'SELECT items.*,
            COALESCE(ROUND(AVG(reviews.rating), 1), 0) AS overall_rating,
            COUNT(reviews.id) AS review_count
     FROM items
     LEFT JOIN reviews ON reviews.item_id = items.id
     WHERE items.id = ?
     GROUP BY items.id'
);

$centerStatement->execute([$itemId]);
$center = $centerStatement->fetch();

if (!$center) {
    http_response_code(404);
    exit('Inspection center not found.');
}

$centerDisplayInfo = [
    1 => 'Sunday–Saturday: 7:00 AM–11:00 PM',
    2 => 'Sunday–Thursday and Saturday: 7:00 AM–11:00 PM; Friday: Closed',
    3 => 'Sunday–Thursday and Saturday: 7:00 AM–11:00 PM; Friday: 3:00 PM–11:00 PM',
    4 => 'Sunday–Thursday and Saturday: 7:15 AM–10:45 PM; Friday: Closed',
    5 => 'Sunday–Thursday and Saturday: 7:00 AM–11:00 PM; Friday: Closed',
    6 => 'Sunday–Thursday and Saturday: 7:00 AM–11:00 PM; Friday: 3:00 PM–11:00 PM',
];

$workingHours = $centerDisplayInfo[$itemId] ?? 'Hours not listed';
$displayRating = number_format((float)$center['overall_rating'], 1);
$phone = trim((string)($center['phone'] ?? ''));

$reviewsStatement = $pdo->prepare(
    'SELECT name, body, rating
     FROM reviews
     WHERE item_id = ?
     ORDER BY id DESC'
);

$reviewsStatement->execute([$itemId]);
$reviews = $reviewsStatement->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="images/inspection-mark.svg">
    <meta name="description" content="Center information and visitor reviews in Riyadh.">
    <title><?= e($center['name']) ?> | Riyadh Inspection Directory</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="details-page">
    <header class="site-header">
        <a class="brand" href="index.html" aria-label="Riyadh Inspection Directory home"><img class="brand-mark" src="images/inspection-mark.svg" alt=""><span class="brand-name">Riyadh Inspection Directory</span></a>

        <nav aria-label="Main navigation">
            <a href="index.html">Home</a>
            <a href="about.html">About</a>
            <a href="admin-login.php">Admin Login</a>
        </nav>
    </header>

    <main>
        <a
            class="back-link"
            href="index.html#centers"
            aria-label="Back to centers"
            title="Back to centers"
        >&larr;</a>

        <section class="panel" aria-labelledby="center-name">
            <p class="eyebrow">CENTER DETAILS</p>

            <h1 id="center-name"><?= e($center['name']) ?></h1>

            <?php if (!empty($center['logo'])): ?>
                <img
                    class="center-photo"
                    src="<?= e($center['logo']) ?>"
                    alt="Photo of <?= e($center['name']) ?>"
                >
            <?php endif; ?>

            <p><?= nl2br(e($center['description'])) ?></p>

            <div class="center-facts">
                <p>
                    <strong>Address:</strong>
                    <?= e(implode(' · ', array_filter([
                        $center['city'],
                        $center['address'] ?? ''
                    ]))) ?>
                </p>

                <p>
                    <strong>Phone:</strong>
                    <?= e($phone !== '' ? $phone : 'Not listed') ?>
                </p>

                <p>
                    <strong>Working hours:</strong>
                    <?= e($workingHours) ?>
                </p>

                <p class="rating">
                    <strong>Overall rating:</strong>
                    &starf; <?= e($displayRating) ?>
                    (<?= (int)$center['review_count'] ?> reviews)
                </p>
            </div>
        </section>

        <section class="panel" id="reviews" aria-labelledby="reviews-title">
            <p class="eyebrow">CUSTOMER REVIEWS</p>

            <h2 id="reviews-title">
                Reviews for <?= e($center['name']) ?>
            </h2>

            <?php if (!$reviews): ?>
                <p>No reviews yet. Be the first to share your experience.</p>
            <?php endif; ?>

            <?php foreach ($reviews as $review): ?>
                <article class="review">
                    <h3><?= e($review['name']) ?></h3>

                    <p
                        class="rating"
                        aria-label="Rating: <?= (int)$review['rating'] ?> out of 5"
                    >
                        &starf; <?= (int)$review['rating'] ?>/5
                    </p>

                    <p><?= nl2br(e($review['body'])) ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="panel" id="add-review" aria-labelledby="add-review-title">
            <p class="eyebrow">ADD YOUR REVIEW</p>

            <h2 id="add-review-title">Share your experience</h2>

            <?php if ($errors): ?>
                <ul class="form-errors">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form
                class="review-form"
                method="post"
                action="center_details.php?id=<?= (int)$itemId ?>#add-review"
            >
                <label for="reviewer-name">Your name</label>
                <input
                    id="reviewer-name"
                    name="reviewer_name"
                    maxlength="100"
                    required
                    value="<?= e($_POST['reviewer_name'] ?? '') ?>"
                >

                <label for="rating">Rating</label>
                <select id="rating" name="rating" required>
                    <option value="">Choose a rating</option>

                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <option
                            value="<?= $i ?>"
                            <?= (($_POST['rating'] ?? '') == $i) ? 'selected' : '' ?>
                        >
                            <?= $i ?> / 5
                        </option>
                    <?php endfor; ?>
                </select>

                <label for="review-body">Your review</label>
                <textarea
                    id="review-body"
                    name="review_body"
                    maxlength="2000"
                    required
                ><?= e($_POST['review_body'] ?? '') ?></textarea>

                <button class="button" type="submit">Submit review</button>
            </form>
        </section>
    </main>

    <footer>
        <p>IT1390 University Project — Riyadh Inspection Directory</p>
    </footer>
</body>
</html>
