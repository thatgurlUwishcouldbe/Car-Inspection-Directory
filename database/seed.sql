USE car_inspection_directory;

INSERT INTO categories (name, description)
SELECT
    'Periodic Vehicle Inspection',
    'Periodic vehicle inspection centers in Riyadh'
WHERE NOT EXISTS (
    SELECT 1
    FROM categories
    WHERE name = 'Periodic Vehicle Inspection'
);

SET @inspection_category_id = (
    SELECT id
    FROM categories
    WHERE name = 'Periodic Vehicle Inspection'
    LIMIT 1
);

-- Rename existing center records and set the shared phone number.
UPDATE items
SET
    name = CASE name
        WHEN '001 - Riyadh - Northeast' THEN 'Al Munsiyah Northeast'
        WHEN '002 - Riyadh - South' THEN 'Dirab South'
        WHEN 'North Riyadh' THEN 'Al Qirawan North South'
        WHEN '099 - Central Riyadh' THEN 'Central Al Manar'
        WHEN '069.1 - East Riyadh' THEN 'Al Masane Southwest'
        WHEN '084.2 - West Riyadh' THEN 'Airport North'
        ELSE name
    END,
    phone = '920014531'
WHERE name IN (
    '001 - Riyadh - Northeast',
    '002 - Riyadh - South',
    'North Riyadh',
    '099 - Central Riyadh',
    '069.1 - East Riyadh',
    '084.2 - West Riyadh',
    'Al Munsiyah Northeast',
    'Dirab South',
    'Al Qirawan North South',
    'Central Al Manar',
    'Al Masane Southwest',
    'Airport North'
);

-- Add any centers that do not already exist.
INSERT INTO items
    (name, logo, description, category_id, city, address, phone)
SELECT
    center.name,
    center.logo,
    center.description,
    @inspection_category_id,
    'Riyadh',
    center.address,
    '920014531'
FROM (
    SELECT
        'Al Munsiyah Northeast' AS name,
        'images/center-northeast.jpg' AS logo,
        'Periodic vehicle inspection center in Al Munsiyah.' AS description,
        'Al Munsiyah, Riyadh' AS address

    UNION ALL SELECT
        'Dirab South',
        'images/center-south.jpg',
        'Periodic vehicle inspection center on Dirab Road, Okaz.',
        'Dirab Road, Okaz, Riyadh'

    UNION ALL SELECT
        'Al Qirawan North South',
        'images/center-north.jpg',
        'Periodic vehicle inspection center in Al Qirawan.',
        'Al Qirawan, Riyadh'

    UNION ALL SELECT
        'Central Al Manar',
        'images/center-central.jpg',
        'Periodic vehicle inspection center in central Riyadh.',
        'Central Riyadh'

    UNION ALL SELECT
        'Al Masane Southwest',
        'images/center-east.jpg',
        'Periodic vehicle inspection center in Al Saadah.',
        'Al Saadah, Riyadh'

    UNION ALL SELECT
        'Airport North',
        'images/center-west.jpg',
        'Periodic vehicle inspection center in Namar.',
        'Namar Capital Industrial, Riyadh'
) AS center
WHERE NOT EXISTS (
    SELECT 1
    FROM items AS existing
    WHERE existing.name = center.name
);

-- Add a clearly labeled sample review only when a center has no reviews.
INSERT INTO reviews (item_id, name, body, rating)
SELECT
    items.id,
    'Demo Reviewer',
    'Sample review added for project demonstration.',
    sample.rating
FROM (
    SELECT 'Al Munsiyah Northeast' AS item_name, 5 AS rating
    UNION ALL SELECT 'Dirab South', 4
    UNION ALL SELECT 'Al Qirawan North South', 5
    UNION ALL SELECT 'Central Al Manar', 4
    UNION ALL SELECT 'Al Masane Southwest', 5
    UNION ALL SELECT 'Airport North', 4
) AS sample
JOIN items
    ON items.name = sample.item_name
WHERE NOT EXISTS (
    SELECT 1
    FROM reviews
    WHERE reviews.item_id = items.id
);

-- Add or update the project admin accounts.
INSERT INTO admins (username, password, email)
VALUES
    ('Renad', '445003490', 'renad@example.com'),
    ('Rafa',  '446013256', 'rafa@example.com'),
    ('Reema', '446016988', 'reema@example.com'),
    ('Sarah', '445000892', 'sarah@example.com'),
    ('Jood',  '445004737', 'jood@example.com')
ON DUPLICATE KEY UPDATE
    password = VALUES(password),
    email = VALUES(email);