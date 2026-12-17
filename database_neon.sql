-- Clothing Inventory Management System
-- PostgreSQL / Neon schema and sample data.
-- Run this in the Neon SQL Editor (or with psql) on your Neon database.
-- Neon creates the database for you, so there is no CREATE DATABASE step.
-- Create the first administrator afterwards with: php create_admin.php

DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
    id          SERIAL PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,              -- password_hash() value only
    created_at  TIMESTAMPTZ  NOT NULL DEFAULT NOW()
);

CREATE TABLE products (
    id            SERIAL PRIMARY KEY,
    product_name  VARCHAR(150)  NOT NULL,
    brand         VARCHAR(100)  NOT NULL,
    category      VARCHAR(10)   NOT NULL CHECK (category IN ('Men','Women','Unisex')),
    size          VARCHAR(4)    NOT NULL CHECK (size IN ('XS','S','M','L','XL','XXL')),
    color         VARCHAR(50)   NOT NULL,
    sku           VARCHAR(40)   NOT NULL UNIQUE,
    price         NUMERIC(10,2) NOT NULL DEFAULT 0.00,   -- PKR
    quantity      INTEGER       NOT NULL DEFAULT 0 CHECK (quantity >= 0),
    description   TEXT,
    status        VARCHAR(10)   NOT NULL DEFAULT 'active' CHECK (status IN ('active','inactive')),
    image         VARCHAR(255),
    created_at    TIMESTAMPTZ   NOT NULL DEFAULT NOW(),
    updated_at    TIMESTAMPTZ   NOT NULL DEFAULT NOW()
);

CREATE INDEX idx_products_status ON products (status);
CREATE INDEX idx_products_category ON products (category);

-- Keeps updated_at correct on every UPDATE (PostgreSQL equivalent of MySQL ON UPDATE).
CREATE OR REPLACE FUNCTION set_updated_at() RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = NOW();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER products_set_updated_at
BEFORE UPDATE ON products
FOR EACH ROW EXECUTE FUNCTION set_updated_at();

-- Sample data (10 products)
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
