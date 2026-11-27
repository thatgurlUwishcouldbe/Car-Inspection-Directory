<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/config.php';

$sql = "
    SELECT
        items.id,
        items.name,
        items.logo,
        items.description,
        items.city,
        items.address,
        items.phone,
        COALESCE(ROUND(AVG(reviews.rating), 1), 0) AS overall_rating,
        COUNT(reviews.id) AS review_count
    FROM items
    LEFT JOIN reviews
        ON reviews.item_id = items.id
    GROUP BY
        items.id,
        items.name,
        items.logo,
        items.description,
        items.city,
        items.address,
        items.phone
    ORDER BY items.name
";

$statement = $pdo->query($sql);
$items = $statement->fetchAll();

echo json_encode(
    $items,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);