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

INSERT INTO items
  (name, logo, description, category_id, city, address, phone)
SELECT
  center.name,
  center.logo,
  center.description,
  @inspection_category_id,
  'Riyadh',
  center.address,
  NULL
FROM (
  SELECT
    '001 - Riyadh - Northeast' AS name,
    'images/center-northeast.jpg' AS logo,
    'Periodic vehicle inspection center in Al Munsiyah.' AS description,
    'Al Munsiyah, Riyadh' AS address

  UNION ALL

  SELECT
    '002 - Riyadh - South',
    'images/center-south.jpg',
    'Periodic vehicle inspection center on Dirab Road, Okaz.',
    'Dirab Road, Okaz, Riyadh'

  UNION ALL

  SELECT
    'North Riyadh',
    'images/center-north.jpg',
    'Periodic vehicle inspection center in Al Qirawan.',
    'Al Qirawan, Riyadh'

  UNION ALL

  SELECT
    '099 - Central Riyadh',
    'images/center-central.jpg',
    'Periodic vehicle inspection center in central Riyadh.',
    'Central Riyadh'

  UNION ALL

  SELECT
    '069.1 - East Riyadh',
    'images/center-east.jpg',
    'Periodic vehicle inspection center in Al Saadah.',
    'Al Saadah, Riyadh'

  UNION ALL

  SELECT
    '084.2 - West Riyadh',
    'images/center-west.jpg',
    'Periodic vehicle inspection center in Namar.',
    'Namar Capital Industrial, Riyadh'
) AS center
LEFT JOIN items AS existing
  ON existing.name = center.name
WHERE existing.id IS NULL;

INSERT INTO reviews (item_id, name, body, rating)
SELECT
  items.id,
  'Demo Reviewer',
  'Sample review added for project demonstration.',
  sample.rating
FROM (
  SELECT '001 - Riyadh - Northeast' AS item_name, 5 AS rating
  UNION ALL SELECT '002 - Riyadh - South', 4
  UNION ALL SELECT 'North Riyadh', 5
  UNION ALL SELECT '099 - Central Riyadh', 4
  UNION ALL SELECT '069.1 - East Riyadh', 5
  UNION ALL SELECT '084.2 - West Riyadh', 4
) AS sample
JOIN items
  ON items.name = sample.item_name
WHERE NOT EXISTS (
  SELECT 1
  FROM reviews
  WHERE reviews.item_id = items.id
    AND reviews.name = 'Demo Reviewer'
    AND reviews.body = 'Sample review added for project demonstration.'
);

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