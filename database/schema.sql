CREATE DATABASE IF NOT EXISTS invoice_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE invoice_app;

CREATE TABLE IF NOT EXISTS customers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    tier ENUM('Bronze','Silver','Gold','Platinum') NOT NULL DEFAULT 'Bronze',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (unit_price >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS invoices (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_id BIGINT UNSIGNED NOT NULL,
    customer_tier VARCHAR(20) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    discount_rate DECIMAL(5,2) NOT NULL,
    discount_amount DECIMAL(12,2) NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_invoice_customer FOREIGN KEY (customer_id) REFERENCES customers(id),
    CHECK (subtotal >= 0 AND discount_amount >= 0 AND total >= 0)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS invoice_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    invoice_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    description VARCHAR(255) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    line_subtotal DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_item_invoice FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
    CONSTRAINT fk_item_product FOREIGN KEY (product_id) REFERENCES products(id),
    CHECK (quantity > 0 AND unit_price >= 0 AND line_subtotal >= 0)
) ENGINE=InnoDB;

INSERT IGNORE INTO customers (name, email, tier) VALUES
('Aarav Sharma', 'aarav@example.com', 'Gold'),
('Meera Patel', 'meera@example.com', 'Silver'),
('Rohan Verma', 'rohan@example.com', 'Bronze'),
('Ananya Singh', 'ananya@example.com', 'Platinum');

INSERT INTO products (name, unit_price)
SELECT 'Wireless Keyboard', 2500.00 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Wireless Keyboard');
INSERT INTO products (name, unit_price)
SELECT 'USB-C Hub', 1800.00 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'USB-C Hub');
INSERT INTO products (name, unit_price)
SELECT 'Laptop Stand', 1200.00 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Laptop Stand');
INSERT INTO products (name, unit_price)
SELECT 'Monitor', 8000.00 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Monitor');
