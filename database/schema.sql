CREATE DATABASE car_inspection_directory
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE car_inspection_directory;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT
) ENGINE=InnoDB;

CREATE TABLE items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  logo VARCHAR(255),
  description TEXT NOT NULL,
  category_id INT,
  city VARCHAR(100) NOT NULL,
  address VARCHAR(255),
  phone VARCHAR(30),
  FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  item_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  body TEXT NOT NULL,
  rating TINYINT UNSIGNED NOT NULL,
  FOREIGN KEY (item_id) REFERENCES items(id)
    ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (name, description)
VALUES ('Periodic Vehicle Inspection', 'Vehicle inspection centers');