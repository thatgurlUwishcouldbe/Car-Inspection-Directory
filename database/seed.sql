USE car_inspection_directory;

-- Center names and locations are based on SASO's official locations page:
-- https://saso.gov.sa/ar/eservices/CarsSafetySites/Pages/Locations.aspx

-- These are illustrative photos, not photos of the individual branches.
-- center-northeast.jpg: https://www.pexels.com/photo/a-man-repairing-a-car-11139242/
-- center-south.jpg: https://www.pexels.com/photo/two-workers-conduct-vehicle-inspection-in-garage-31101763/
-- center-north.jpg: https://www.pexels.com/photo/serious-mechanic-checking-car-wheels-on-lift-in-modern-car-service-garage-3807799/
-- center-central.jpg: https://www.pexels.com/photo/car-on-lift-at-auto-the-repair-shop-8985667/
-- center-east.jpg: https://www.pexels.com/photo/white-car-in-a-garage-for-check-up-8986138/
-- center-west.jpg: https://www.pexels.com/photo/mechanic-fixing-a-car-in-a-garage-8985604/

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
VALUES
  (
    '001 - Riyadh - Northeast',
    'images/center-northeast.jpg',
    'Periodic vehicle inspection center in Al Munsiyah.',
    @inspection_category_id,
    'Riyadh',
    'Al Munsiyah, Riyadh',
    NULL
  ),
  (
    '002 - Riyadh - South',
    'images/center-south.jpg',
    'Periodic vehicle inspection center on Dirab Road, Okaz.',
    @inspection_category_id,
    'Riyadh',
    'Dirab Road, Okaz, Riyadh',
    NULL
  ),
  (
    'North Riyadh',
    'images/center-north.jpg',
    'Periodic vehicle inspection center in Al Qirawan.',
    @inspection_category_id,
    'Riyadh',
    'Al Qirawan, Riyadh',
    NULL
  ),
  (
    '099 - Central Riyadh',
    'images/center-central.jpg',
    'Periodic vehicle inspection center in central Riyadh.',
    @inspection_category_id,
    'Riyadh',
    'Central Riyadh',
    NULL
  ),
  (
    '069.1 - East Riyadh',
    'images/center-east.jpg',
    'Periodic vehicle inspection center in Al Saadah.',
    @inspection_category_id,
    'Riyadh',
    'Al Saadah, Riyadh',
    NULL
  ),
  (
    '084.2 - West Riyadh',
    'images/center-west.jpg',
    'Periodic vehicle inspection center in Namar.',
    @inspection_category_id,
    'Riyadh',
    'Namar Capital Industrial, Riyadh',
    NULL
  );