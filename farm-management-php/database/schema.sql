CREATE DATABASE IF NOT EXISTS farmers
CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE farmers;

CREATE TABLE IF NOT EXISTS `user` (
    id INT NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('farmer','customer','admin') NOT NULL DEFAULT 'customer',
    PRIMARY KEY (id),
    UNIQUE KEY unique_user_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS farming (
    fid INT NOT NULL AUTO_INCREMENT,
    farmingtype VARCHAR(200) NOT NULL,
    PRIMARY KEY (fid),
    UNIQUE KEY unique_farmingtype (farmingtype)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO farming (farmingtype) VALUES
('Seed Farming'),
('coccon'),
('silk');

CREATE TABLE IF NOT EXISTS addagroproducts (
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    pid INT NOT NULL AUTO_INCREMENT,
    productname VARCHAR(100) NOT NULL,
    productdesc TEXT NOT NULL,
    price INT NOT NULL,
    PRIMARY KEY (pid)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS register (
    rid INT NOT NULL AUTO_INCREMENT,
    farmername VARCHAR(50) NOT NULL,
    adharnumber VARCHAR(20) NOT NULL,
    age INT NOT NULL,
    gender VARCHAR(50) NOT NULL,
    phonenumber VARCHAR(12) NOT NULL,
    address VARCHAR(100) NOT NULL,
    farming VARCHAR(50) NOT NULL,
    PRIMARY KEY (rid)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS trig (
    id INT NOT NULL AUTO_INCREMENT,
    fid VARCHAR(50) NOT NULL,
    action VARCHAR(50) NOT NULL,
    timestamp DATETIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

DELIMITER $$

CREATE TRIGGER deletion
BEFORE DELETE ON register
FOR EACH ROW
BEGIN
    INSERT INTO trig (fid, action, timestamp)
    VALUES (OLD.rid, 'FARMER DELETED', NOW());
END$$

CREATE TRIGGER insertion
AFTER INSERT ON register
FOR EACH ROW
BEGIN
    INSERT INTO trig (fid, action, timestamp)
    VALUES (NEW.rid, 'Farmer Inserted', NOW());
END$$

CREATE TRIGGER updation
AFTER UPDATE ON register
FOR EACH ROW
BEGIN
    INSERT INTO trig (fid, action, timestamp)
    VALUES (NEW.rid, 'FARMER UPDATED', NOW());
END$$

DELIMITER ;

CREATE TABLE IF NOT EXISTS orders (
    order_id INT NOT NULL AUTO_INCREMENT,
    customer_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    farmer_email VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(12,2) NOT NULL,
    status ENUM('Pending','Accepted','Delivered','Cancelled')
        NOT NULL DEFAULT 'Pending',
    order_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (order_id),
    KEY idx_customer_id (customer_id),
    KEY idx_farmer_email (farmer_email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
