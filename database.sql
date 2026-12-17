-- Clothing Inventory Management System
-- Database schema and sample data.
-- Import with phpMyAdmin, or run: mysql -u root < database.sql
-- No administrator is created here. Create one with: php create_admin.php

CREATE DATABASE IF NOT EXISTS clothing_inventory
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE clothing_inventory;

DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL,
    password    VARCHAR(255)  NOT NULL,            -- stored as a password_hash() value only
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_admins_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE products (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_name  VARCHAR(150)   NOT NULL,
    brand         VARCHAR(100)   NOT NULL,
    category      ENUM('Men','Women','Unisex') NOT NULL,
    size          ENUM('XS','S','M','L','XL','XXL') NOT NULL,
    color         VARCHAR(50)    NOT NULL,
    sku           VARCHAR(40)    NOT NULL,
    price         DECIMAL(10,2)  NOT NULL DEFAULT 0.00,   -- PKR
    quantity      INT UNSIGNED   NOT NULL DEFAULT 0,
    description   TEXT           NULL,
    status        ENUM('active','inactive') NOT NULL DEFAULT 'active',
    image         VARCHAR(255)   NULL,                    -- relative path, e.g. images/products/x.png
    created_at    TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_products_sku (sku),
    KEY idx_products_status (status),
    KEY idx_products_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO products (product_name, brand, category, size, color, sku, price, quantity, description, status, image) VALUES
('Men''s Casual T-Shirt', 'Urban Thread', 'Men', 'M', 'Navy Blue', 'MTS-NAV-M', 1490.00, 40,
 'A soft everyday crew-neck tee made from breathable 100% cotton. Relaxed fit that works for work or weekends.',
 'active', 'images/products/men-casual-tshirt.png'),

('Women''s Summer Dress', 'Bloom & Co', 'Women', 'S', 'Blush Pink', 'WSD-BLS-S', 3290.00, 18,
 'A light, flowy midi dress with a fitted waist and a soft viscose blend. Ideal for summer events.',
 'active', 'images/products/women-summer-dress.png'),

('Men''s Denim Jeans', 'Denim House', 'Men', 'L', 'Mid Blue', 'MDJ-MBL-L', 3990.00, 25,
 'Classic straight-leg denim with a comfortable mid-rise and durable stitching.',
 'active', 'images/products/men-denim-jeans.png'),

('Women''s Wide-Leg Trousers', 'Atelier Nine', 'Women', 'M', 'Charcoal', 'WWT-CHR-M', 2890.00, 0,
 'Tailored wide-leg trousers with a high waist and smooth crepe fabric. Currently restocking.',
 'active', 'images/products/women-wide-leg-trousers.png'),

('Men''s Formal Shirt', 'Crest & Collar', 'Men', 'L', 'Sky Blue', 'MFS-SKY-L', 2650.00, 30,
 'A crisp long-sleeve formal shirt with a button-down collar and a wrinkle-resistant finish.',
 'active', 'images/products/men-formal-shirt.png'),

('Women''s Oversized Hoodie', 'Cozy Street', 'Women', 'XL', 'Mocha Brown', 'WOH-MOC-XL', 2490.00, 12,
 'A roomy fleece-lined hoodie with a drop-shoulder fit and a kangaroo pocket.',
 'active', 'images/products/women-oversized-hoodie.png'),

('Men''s Cotton Sweatshirt', 'Northline', 'Men', 'XL', 'Olive Green', 'MCS-OLV-XL', 2190.00, 8,
 'A warm crew-neck sweatshirt in brushed cotton with ribbed cuffs and hem.',
 'active', 'images/products/men-cotton-sweatshirt.png'),

('Women''s Denim Jacket', 'Denim House', 'Women', 'M', 'Light Wash', 'WDJ-LWS-M', 4590.00, 6,
 'A timeless denim jacket with button closure, two chest pockets, and a slightly cropped length.',
 'active', 'images/products/women-denim-jacket.png'),

('Men''s Casual Polo Shirt', 'Urban Thread', 'Men', 'M', 'Maroon', 'MPS-MAR-M', 1890.00, 22,
 'A breathable pique polo with a two-button placket. Smart enough for the office, relaxed enough for weekends.',
 'active', 'images/products/men-casual-polo.png'),

('Women''s Long Cardigan', 'Atelier Nine', 'Women', 'S', 'Beige', 'WLC-BEI-S', 3150.00, 9,
 'A long, lightweight knit cardigan with open front and deep side pockets. Seasonal item, currently not shown on the store.',
 'inactive', 'images/products/women-long-cardigan.png');
