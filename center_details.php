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
            'INSERT INTO reviews (item_id, name, body, rating) VALUES (?, ?, ?, ?)'
        );
        $insert->execute([$itemId, $reviewerName, $reviewBody, $rating]);
        header('Location: center_details.php?id=' . $itemId . '#reviews');
        exit;
    }
}

$centerStatement = $pdo->prepare(
    'SELECT items.*, COALESCE(ROUND(AVG(reviews.rating), 1), 0) AS overall_rating,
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

$displayNames = [
    1 => 'Al Munsiyah Northeast',
    2 => 'Dirab South',
    3 => 'Al Qirawan North South',
    4 => 'Central Al Manar',
    5 => 'Al Masane Southwest',
    6 => 'Airport North',
];
if (isset($displayNames[$itemId])) {
    $center['name'] = $displayNames[$itemId];
}

$reviewsStatement = $pdo->prepare(
    'SELECT name, body, rating FROM reviews WHERE item_id = ? ORDER BY id DESC'
);
$reviewsStatement->execute([$itemId]);
$reviews = $reviewsStatement->fetchAll();

// Display-only values, selected by the center ID in the page URL.
// Replace the sample IDs and text with your centers' actual values.
$centerDisplayInfo = [
    1 => ['hours' => 'Sunday–Saturday: 7:00 AM–11:00 PM', 'rating' => '3.8'],
    2 => ['hours' => 'Sunday–Thursday and Saturday: 7:00 AM–11:00 PM; Friday: Closed', 'rating' => '3.7'],
    3 => ['hours' => 'Sunday–Thursday and Saturday: 7:00 AM–11:00 PM; Friday: 3:00 PM–11:00 PM', 'rating' => '4.0'],
    4 => ['hours' => 'Sunday–Thursday and Saturday: 7:15 AM–10:45 PM; Friday: Closed', 'rating' => '3.9'],
    5 => ['hours' => 'Sunday–Thursday and Saturday: 7:00 AM–11:00 PM; Friday: Closed', 'rating' => '4.4'],
    6 => ['hours' => 'Sunday–Thursday and Saturday: 7:00 AM–11:00 PM; Friday: 3:00 PM–11:00 PM', 'rating' => '3.7'],
];
$displayInfo = $centerDisplayInfo[$itemId] ?? ['hours' => 'Hours not listed', 'rating' => 'Not rated'];
$workingHours = $displayInfo['hours'];
$displayRating = $displayInfo['rating'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Center information and visitor reviews in Riyadh.">
    <title><?= e($center['name']) ?> | Riyadh Inspection Directory</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .details-page main { width: min(100% - 2rem, 1100px); margin: 2.5rem auto; }
        .details-page .panel { background: #fff; border: 1px solid #e5e7eb; border-radius: 14px; padding: clamp(1.25rem, 3vw, 2rem); margin-bottom: 1.5rem; color: #172033; }
        .details-page .panel h1, .details-page .panel h2, .details-page .panel h3, .details-page .panel p, .details-page .panel label { color: #172033; }
        .details-page .panel h1, .details-page .panel h2, .details-page .panel h3 { font-family: "Segoe UI", Arial, sans-serif; letter-spacing: normal; text-transform: none; }
        .details-page .panel .eyebrow { color: #168fbe; }
        .details-page .panel .rating { color: #b77900; }
        .details-page .eyebrow { letter-spacing: .12em; font-size: .78rem; font-weight: 700; }
        .center-photo { width: 100%; max-height: 360px; object-fit: cover; border-radius: 10px; margin: 1rem 0; }
        .center-facts { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: .8rem 1.5rem; }
        .review { border-top: 1px solid #e5e7eb; padding: 1rem 0; }
        .review-form { display: grid; gap: .85rem; }
        .review-form input, .review-form select, .review-form textarea { display: block; width: 100%; margin-top: .35rem; padding: .75rem; border: 1px solid #cbd5e1; border-radius: 8px; font: inherit; }
        .review-form textarea { min-height: 120px; resize: vertical; }
        .form-errors { color: #a12622; }
        .back-link { display: inline-block; margin-bottom: 1rem; }
    </style>
</head>
<body class="home-page details-page">
    <header class="site-header">
        <a class="brand" href="index.html">Riyadh Inspection Directory</a>
        <nav aria-label="Main navigation">
            <a href="index.html">Home</a>
            <a href="about.html">About</a>
            <a href="admin-login.php">Admin Login</a>
        </nav>
    </header>

    <main>
        <a class="back-link" href="index.html#centers">&larr; Back to centers</a>
        <section class="panel" aria-labelledby="center-name">
            <p class="eyebrow">CENTER DETAILS</p>
            <h1 id="center-name"><?= e($center['name']) ?></h1>
            <?php if (!empty($center['logo'])): ?>
                <img class="center-photo" src="<?= e($center['logo']) ?>" alt="Photo of <?= e($center['name']) ?>">
            <?php endif; ?>
            <p><?= nl2br(e($center['description'])) ?></p>
            <div class="center-facts">
                <p><strong>Address:</strong> <?= e(implode(' · ', array_filter([$center['city'], $center['address'] ?? '']))) ?></p>
                <p><strong>Phone:</strong> <?= e('920014531') ?></p>
                <p><strong>Working hours:</strong> <?= e($workingHours) ?></p>
                <p class="rating"><strong>Overall rating:</strong> &starf; <?= e($displayRating) ?> (<?= (int)$center['review_count'] ?> reviews)</p>
            </div>
        </section>

        <section class="panel" id="reviews" aria-labelledby="reviews-title">
            <p class="eyebrow">CUSTOMER REVIEWS</p>
            <h2 id="reviews-title">Reviews for <?= e($center['name']) ?></h2>
            <?php if (!$reviews): ?>
                <p>No reviews yet. Be the first to share your experience.</p>
            <?php endif; ?>
            <?php foreach ($reviews as $review): ?>
                <article class="review">
                    <h3><?= e($review['name']) ?></h3>
                    <p class="rating" aria-label="Rating: <?= (int)$review['rating'] ?> out of 5">&starf; <?= (int)$review['rating'] ?>/5</p>
                    <p><?= nl2br(e($review['body'])) ?></p>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="panel" id="add-review" aria-labelledby="add-review-title">
            <p class="eyebrow">ADD YOUR REVIEW</p>
            <h2 id="add-review-title">Share your experience</h2>
            <?php if ($errors): ?>
                <ul class="form-errors"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
            <?php endif; ?>
            <form class="review-form" method="post" action="center_details.php?id=<?= (int)$itemId ?>#add-review">
                <label>Your name
                    <input name="reviewer_name" maxlength="100" required value="<?= e($_POST['reviewer_name'] ?? '') ?>">
                </label>
                <label>Rating
                    <select name="rating" required>
                        <option value="">Choose a rating</option>
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <option value="<?= $i ?>" <?= (($_POST['rating'] ?? '') == $i) ? 'selected' : '' ?>><?= $i ?> / 5</option>
                        <?php endfor; ?>
                    </select>
                </label>
                <label>Your review
                    <textarea name="review_body" maxlength="2000" required><?= e($_POST['review_body'] ?? '') ?></textarea>
                </label>
                <button class="button" type="submit">Submit review</button>
            </form>
        </section>
    </main>
    <footer><p>IT1390 University Project — Riyadh Inspection Directory</p></footer>
</body>
</html>
