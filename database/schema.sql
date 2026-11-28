CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL UNIQUE,
    logo VARCHAR(255),
    description TEXT NOT NULL,
    category_id INT,
    city VARCHAR(100) NOT NULL,
    address VARCHAR(255),
    phone VARCHAR(30),
    INDEX idx_items_city (city),
    FOREIGN KEY (category_id) REFERENCES categories(id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    body TEXT NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    INDEX idx_reviews_item (item_id),
    CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5),
    FOREIGN KEY (item_id) REFERENCES items(id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (name, description)
VALUES (
    'Periodic Vehicle Inspection',
    'Periodic vehicle inspection centers in Riyadh'
)
ON DUPLICATE KEY UPDATE
    description = VALUES(description);