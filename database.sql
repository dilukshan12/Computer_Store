-- Online Computer Store Database Schema
-- Run this SQL script in phpMyAdmin to create the database and tables

CREATE DATABASE IF NOT EXISTS computer_store;
USE computer_store;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    specifications TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255),
    category VARCHAR(50) NOT NULL,
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status VARCHAR(20) DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table (to store individual items in each order)
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Insert sample admin user (password: admin123)
-- Password hash for 'admin123' using password_hash()
-- Using INSERT IGNORE to avoid duplicate entry error if admin already exists
INSERT IGNORE INTO users (name, email, password, is_admin) VALUES
('Admin User', 'admin@store.com', '$2y$10$COSNDd8eKxFA5NpvGnc2VuF98vWMsqEdUXvnDzC1or.u2I0Oo0Pq.', 1);

-- Insert sample products
INSERT INTO products (name, description, specifications, price, image_url, category, stock) VALUES
('Gaming Laptop Pro', 'High-performance gaming laptop with RTX 4070, 16GB RAM, 1TB SSD', 'Processor: Intel Core i7-13700H\nGraphics: NVIDIA RTX 4070 (8GB VRAM)\nMemory: 16GB DDR5 RAM\nStorage: 1TB NVMe SSD\nDisplay: 15.6" FHD 144Hz IPS\nBattery: 90Wh\nWeight: 2.3kg\nOS: Windows 11 Home', 1299.99, 'assets/Products/Gaming Laptop Pro.jpg', 'Laptops', 15),
('Business Desktop', 'Reliable desktop computer for office work, Intel i7, 16GB RAM', 'Processor: Intel Core i7-12700\nGraphics: Integrated Intel UHD Graphics 770\nMemory: 16GB DDR4 RAM\nStorage: 512GB SSD + 1TB HDD\nPower Supply: 500W 80+ Bronze\nForm Factor: Mid Tower\nOS: Windows 11 Pro\nPorts: USB 3.2, HDMI, DisplayPort', 899.99, 'assets/Products/Office Desktop.jpg', 'Desktops', 20),
('NVIDIA RTX 4090', 'High-end graphics card for gaming and professional work', 'GPU: NVIDIA GeForce RTX 4090\nCUDA Cores: 16384\nMemory: 24GB GDDR6X\nMemory Bus: 384-bit\nBase Clock: 2230 MHz\nBoost Clock: 2520 MHz\nPower Consumption: 450W\nInterface: PCIe 4.0 x16\nDisplay Outputs: 3x DisplayPort 1.4a, 1x HDMI 2.1', 1199.99, 'assets/Products/NVIDIA RTX 4090.webp', 'Graphic Cards', 8),
('DDR5 32GB RAM Kit', '32GB DDR5 RAM kit, 5600MHz, dual channel', 'Capacity: 32GB (2x16GB)\nSpeed: 5600MHz\nType: DDR5\nVoltage: 1.25V\nTiming: CL36\nForm Factor: DIMM\nCompatibility: Intel 12th/13th Gen, AMD Ryzen 7000\nWarranty: Lifetime', 249.99, 'assets/Products/32GB DDR5 RAM Kit.jpg', 'Memories', 30),
('Wireless Gaming Mouse', 'RGB gaming mouse with 16000 DPI sensor', 'Sensor: Optical 16000 DPI\nConnectivity: Wireless 2.4GHz + Bluetooth\nBattery Life: 70 hours\nWeight: 75g\nButtons: 6 programmable\nRGB Lighting: 16.8M colors\nPolling Rate: 1000Hz\nCompatibility: Windows, Mac, Linux', 79.99, 'assets/Products/Wireless Gaming Mouse.webp', 'Accessories', 50),
('Mechanical Gaming Keyboard', 'RGB mechanical keyboard with Cherry MX switches', 'Switch Type: Cherry MX Red\nLayout: Full-size (104 keys)\nBacklighting: RGB per-key\nKeycaps: Double-shot PBT\nConnectivity: USB-C wired\nPolling Rate: 1000Hz\nDimensions: 445 x 135 x 40mm\nWeight: 1.2kg', 149.99, 'assets/Products/Mechanical Gaming Keyboard.jpg', 'Accessories', 40),
('Business Laptop Elite', 'Lightweight ultrabook, Intel i5, 8GB RAM, 512GB SSD', 'Processor: Intel Core i5-1240P\nGraphics: Intel Iris Xe\nMemory: 8GB LPDDR4X\nStorage: 512GB NVMe SSD\nDisplay: 14" FHD IPS\nBattery: 56Wh (up to 12 hours)\nWeight: 1.3kg\nOS: Windows 11 Pro\nPorts: 2x Thunderbolt 4, USB-A, HDMI', 699.99, 'assets/Products/Business Laptop Elite.webp', 'Laptops', 12),
('Gaming Desktop Tower', 'Professional workstation, AMD Ryzen 9, 32GB RAM, 2TB SSD', 'Processor: AMD Ryzen 9 7900X\nGraphics: NVIDIA RTX 4080\nMemory: 32GB DDR5 RAM\nStorage: 2TB NVMe SSD\nPower Supply: 850W 80+ Gold\nCooling: AIO Liquid Cooler\nMotherboard: X670E\nCase: Mid Tower RGB\nOS: Windows 11 Pro', 1899.99, 'assets/Products/Gaming Desktop Tower.jpg', 'Desktops', 5),
('AMD RX 7900 XTX', 'High-performance graphics card, 24GB VRAM', 'GPU: AMD Radeon RX 7900 XTX\nCompute Units: 96\nMemory: 24GB GDDR6\nMemory Bus: 384-bit\nGame Clock: 2300 MHz\nBoost Clock: 2500 MHz\nPower Consumption: 355W\nInterface: PCIe 4.0 x16\nDisplay Outputs: 2x DisplayPort 2.1, 1x HDMI 2.1', 999.99, 'assets/Products/AMD RX 7900 XTX.jpg', 'Graphic Cards', 10),
('16GB DDR4 RAM Kit', '16GB DDR4 RAM kit, 3200MHz', 'Capacity: 16GB (2x8GB)\nSpeed: 3200MHz\nType: DDR4\nVoltage: 1.35V\nTiming: CL16\nForm Factor: DIMM\nCompatibility: Intel 8th-13th Gen, AMD Ryzen\nWarranty: Lifetime', 89.99, 'assets/Products/16GB DDR4 RAM Kit.webp', 'Memories', 60),
('27" 4K Monitor', 'Ultra HD 4K monitor, 27-inch display, perfect for gaming and professional work', 'Screen Size: 27 inches\nResolution: 3840 x 2160 (4K UHD)\nPanel Type: IPS\nRefresh Rate: 60Hz\nResponse Time: 4ms\nBrightness: 350 cd/m²\nContrast: 1000:1\nColor Gamut: 99% sRGB\nPorts: HDMI 2.0, DisplayPort 1.4, USB-C\nVESA Mount: 100x100mm', 449.99, 'assets/Products/27 4K Monitor.jpg', 'Accessories', 25),
('Gaming Headset Pro', 'Premium gaming headset with 7.1 surround sound and noise cancellation', 'Driver Size: 50mm\nFrequency Response: 20Hz - 20kHz\nImpedance: 32 Ohms\nMicrophone: Detachable, noise-cancelling\nConnectivity: 3.5mm jack + USB\nCable Length: 2m\nWeight: 350g\nCompatibility: PC, PS5, Xbox, Switch\nFeatures: 7.1 Surround Sound, RGB Lighting', 129.99, 'assets/Products/Gaming Headset Pro.jpg', 'Accessories', 35);

