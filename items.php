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
        CASE items.id
                WHEN 1 THEN 3.8
                WHEN 2 THEN 3.7
                WHEN 3 THEN 4.0
                WHEN 4 THEN 3.9
                WHEN 5 THEN 4.4
                WHEN 6 THEN 3.7
                ELSE 0
            END AS overall_rating,
        COUNT(reviews.id) AS review_count
    FROM items
    LEFT JOIN reviews ON reviews.item_id = items.id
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
$displayNames = [
    1 => 'Al Munsiyah Northeast',
    2 => 'Dirab South',
    3 => 'Al Qirawan North South',
    4 => 'Central Al Manar',
    5 => 'Al Masane Southwest',
    6 => 'Airport North',
];
foreach ($items as &$item) {
    if (isset($displayNames[(int)$item['id']])) {
        $item['name'] = $displayNames[(int)$item['id']];
    }
}
unset($item);

echo json_encode(
    $items,
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);