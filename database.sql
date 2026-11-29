-- Online Furniture Store Management System Database

CREATE DATABASE IF NOT EXISTS furniture_store;
USE furniture_store;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(50),
    state VARCHAR(50),
    pincode VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admin Table
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    image VARCHAR(255),
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT,
    short_description TEXT,
    price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2),
    quantity INT DEFAULT 0,
    material VARCHAR(100),
    dimensions VARCHAR(100),
    color VARCHAR(50),
    weight VARCHAR(20),
    warranty VARCHAR(50),
    main_image VARCHAR(255),
    gallery_images TEXT,
    featured TINYINT DEFAULT 0,
    status TINYINT DEFAULT 1,
    rating DECIMAL(2,1) DEFAULT 5.0,
    review_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Orders Table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT,
    total_amount DECIMAL(10,2) NOT NULL,
    discount_amount DECIMAL(10,2) DEFAULT 0,
    shipping_amount DECIMAL(10,2) DEFAULT 0,
    final_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    payment_status ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
    payment_method ENUM('cod','online') DEFAULT 'cod',
    shipping_name VARCHAR(100),
    shipping_email VARCHAR(100),
    shipping_phone VARCHAR(20),
    shipping_address TEXT,
    shipping_city VARCHAR(50),
    shipping_state VARCHAR(50),
    shipping_pincode VARCHAR(10),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Order Items Table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT,
    product_name VARCHAR(200),
    product_image VARCHAR(255),
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Gift Cards Table
CREATE TABLE gift_cards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    card_code VARCHAR(50) UNIQUE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    sender_name VARCHAR(100),
    sender_email VARCHAR(100),
    recipient_name VARCHAR(100),
    recipient_email VARCHAR(100),
    message TEXT,
    status ENUM('active','redeemed','expired') DEFAULT 'active',
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expiry_date DATE,
    redeemed_at TIMESTAMP NULL,
    redeemed_by INT,
    FOREIGN KEY (redeemed_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Stores Table
CREATE TABLE stores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(50),
    state VARCHAR(50),
    pincode VARCHAR(10),
    phone VARCHAR(20),
    email VARCHAR(100),
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    working_hours VARCHAR(100),
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cart Table (for logged in users)
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- Reviews Table
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL,
    comment TEXT,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert Default Admin
INSERT INTO admin (username, password, email, full_name) VALUES 
('admin', '$2y$10$vNkWPJXlHmRrzwDvR6uOiu9yyXT4.jMcG3.Hsa6FtwzR7CJG78pWe', 'admin@furniturestore.com', 'Administrator');

-- Insert Categories
INSERT INTO categories (name, slug, description, image) VALUES
('Sofas', 'sofas', 'Comfortable and stylish sofas for your living room', 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400'),
('Beds', 'beds', 'Premium quality beds for peaceful sleep', 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=400'),
('Tables', 'tables', 'Dining and center tables for every space', 'https://images.unsplash.com/photo-1530018607912-eff2daa1bac4?w=400'),
('Chairs', 'chairs', 'Ergonomic and stylish chairs', 'https://images.unsplash.com/photo-1505843490538-5133c6c7d0e1?w=400'),
('Office Furniture', 'office-furniture', 'Professional office furniture solutions', 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=400'),
('Wardrobes', 'wardrobes', 'Spacious wardrobes for organized storage', 'https://images.unsplash.com/photo-1558997519-83ea9252edf8?w=400'),
('Bookshelves', 'bookshelves', 'Elegant bookshelves for your library', 'https://images.unsplash.com/photo-1594620302200-9a762244a156?w=400'),
('Outdoor Furniture', 'outdoor-furniture', 'Durable furniture for outdoor spaces', 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=400');

-- Insert Products
INSERT INTO products (category_id, name, slug, description, short_description, price, discount_price, quantity, material, dimensions, color, weight, warranty, main_image, featured, rating) VALUES
(1, 'Modern Velvet Sofa', 'modern-velvet-sofa', 'Luxurious velvet sofa with premium cushioning', '3-seater velvet sofa in emerald green', 74699, 66399, 15, 'Velvet, Solid Wood', '84"W x 36"D x 32"H', 'Emerald Green', '120 lbs', '5 Years', 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600', 1, 4.8),
(1, 'Leather Sectional Sofa', 'leather-sectional-sofa', 'Genuine leather sectional with chaise lounge', 'L-shaped leather sectional in brown', 207499, 182599, 8, 'Genuine Leather', '108"W x 84"D x 35"H', 'Brown', '200 lbs', '10 Years', 'https://images.unsplash.com/photo-1493663284031-b7e3aefcae8e?w=600', 1, 4.9),
(2, 'King Size Platform Bed', 'king-size-platform-bed', 'Modern platform bed with upholstered headboard', 'King bed with storage drawers', 107899, 91299, 12, 'Solid Wood, Linen', '80"W x 85"D x 48"H', 'Charcoal Grey', '180 lbs', '10 Years', 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=600', 1, 4.7),
(2, 'Queen Storage Bed', 'queen-storage-bed', 'Queen bed with hydraulic storage', 'Space-saving storage bed', 82999, 70549, 20, 'Engineered Wood', '64"W x 85"D x 42"H', 'Walnut', '150 lbs', '5 Years', 'https://images.unsplash.com/photo-1617325247661-675ab4b64ae2?w=600', 1, 4.6),
(3, 'Extendable Dining Table', 'extendable-dining-table', 'Modern dining table seats 6-10', 'Extendable table with solid wood top', 66399, 58099, 10, 'Solid Oak', '72"-96"W x 36"D x 30"H', 'Natural Oak', '95 lbs', '5 Years', 'https://images.unsplash.com/photo-1530018607912-eff2daa1bac4?w=600', 1, 4.8),
(3, 'Glass Top Coffee Table', 'glass-top-coffee-table', 'Contemporary glass coffee table', 'Tempered glass with metal frame', 29049, 24899, 25, 'Tempered Glass, Metal', '48"W x 24"D x 18"H', 'Clear/Black', '45 lbs', '2 Years', 'https://images.unsplash.com/photo-1533090481720-856c6e3c1fdc?w=600', 0, 4.5),
(4, 'Ergonomic Office Chair', 'ergonomic-office-chair', 'High-back ergonomic chair with lumbar support', 'Adjustable office chair with mesh back', 41499, 37349, 30, 'Mesh, Nylon', '26"W x 26"D x 48"H', 'Black', '35 lbs', '5 Years', 'https://images.unsplash.com/photo-1505843490538-5133c6c7d0e1?w=600', 1, 4.7),
(4, 'Accent Lounge Chair', 'accent-lounge-chair', 'Mid-century modern accent chair', 'Stylish lounge chair with wooden legs', 33199, 29049, 18, 'Fabric, Wood', '28"W x 32"D x 33"H', 'Mustard Yellow', '28 lbs', '3 Years', 'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?w=600', 1, 4.6),
(5, 'Executive Desk', 'executive-desk', 'Premium executive desk with drawers', 'Large desk for home office', 99599, 82999, 6, 'Solid Wood', '72"W x 36"D x 30"H', 'Espresso', '165 lbs', '10 Years', 'https://images.unsplash.com/photo-1524758631624-e2822e304c36?w=600', 1, 4.9),
(5, 'Standing Desk Converter', 'standing-desk-converter', 'Adjustable height desk converter', 'Sit-stand desk attachment', 24899, 20749, 40, 'Metal, MDF', '36"W x 22"D', 'White', '32 lbs', '3 Years', 'https://images.unsplash.com/photo-1595515106969-1ce29566ff1c?w=600', 0, 4.4);

-- Insert Stores
INSERT INTO stores (name, address, city, state, pincode, phone, email, working_hours, latitude, longitude) VALUES
('Furniture Store - Downtown', '123 Main Street, Downtown Plaza', 'New York', 'NY', '10001', '+1 (555) 123-4567', 'downtown@furniturestore.com', 'Mon-Sat: 10AM-9PM, Sun: 11AM-7PM', 40.7128, -74.0060),
('Furniture Store - Westside', '456 West Avenue, Westside Mall', 'Los Angeles', 'CA', '90001', '+1 (555) 987-6543', 'westside@furniturestore.com', 'Mon-Sun: 10AM-10PM', 34.0522, -118.2437),
('Furniture Store - Downtown Chicago', '789 North Michigan Avenue', 'Chicago', 'IL', '60601', '+1 (555) 456-7890', 'chicago@furniturestore.com', 'Mon-Sat: 9AM-8PM, Sun: 10AM-6PM', 41.8781, -87.6298);
