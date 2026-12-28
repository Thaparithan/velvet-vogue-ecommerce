
CREATE DATABASE IF NOT EXISTS velvet_vogue;
USE velvet_vogue;



CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (username, email, password)
VALUES (
    'admin',
    'admin@velvetvogue.com',
    '$2y$10$7FZvo2e1TcBbencxnTB0o.WGqeLU.vHVFOVtu1cJQP3ZvjXlcwOqe'
);



CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name)
VALUES
('Men'),
('Women'),
('Accessories');



CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,

    category_id INT NOT NULL,

    name VARCHAR(255) NOT NULL,

    description TEXT,

    material VARCHAR(100),

    price DECIMAL(10,2) NOT NULL,

    discount_price DECIMAL(10,2),

    stock_quantity INT DEFAULT 0,

    gender ENUM('Men','Women','Unisex') DEFAULT 'Unisex',

    brand VARCHAR(100),

    is_featured TINYINT(1) DEFAULT 0,
    is_trending TINYINT(1) DEFAULT 0,
    is_new_arrival TINYINT(1) DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    image_url VARCHAR(1000),

    CONSTRAINT fk_products_categories
    FOREIGN KEY (category_id)
    REFERENCES categories(id)
    ON DELETE CASCADE
);

INSERT INTO products
(
    category_id,
    name,
    description,
    price,
    stock_quantity,
    gender,
    image_url
)
VALUES

(
    1,
    'Classic Black Blazer',
    'A versatile classic black blazer for any formal occasion.',
    15000.00,
    12,
    'Unisex',
    'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?q=80&w=1936&auto=format&fit=crop'
),

(
    2,
    'Elegant Silk Dress',
    'Beautiful flowing silk dress perfect for evening events.',
    18500.00,
    8,
    'Unisex',
    'https://images.unsplash.com/photo-1595777457583-95e059d581b8?q=80&w=1983&auto=format&fit=crop'
),

(
    1,
    'Urban Denim Jacket',
    'Stylish and durable denim jacket for casual wear.',
    12000.00,
    15,
    'Unisex',
    'https://images.unsplash.com/photo-1576871337622-98d48d1cf531?q=80&w=1887&auto=format&fit=crop'
),

(
    3,
    'Leather Crossbody Bag',
    'Premium leather bag with adjustable strap.',
    8500.00,
    20,
    'Unisex',
    'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?q=80&w=2069&auto=format&fit=crop'
),

(
    1,
    'White Essential Tee',
    'High-quality cotton essential t-shirt.',
    3500.00,
    50,
    'Unisex',
    'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?q=80&w=1780&auto=format&fit=crop'
),

(
    1,
    'Slim Fit Chinos',
    'Comfortable slim fit chinos for everyday style.',
    7500.00,
    30,
    'Unisex',
    'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?q=80&w=1897&auto=format&fit=crop'
),

(
    3,
    'Vintage Sunglasses',
    'Classic vintage style sunglasses with UV protection.',
    4200.00,
    25,
    'Unisex',
    'https://images.unsplash.com/photo-1511499767150-a48a237f0083?q=80&w=2080&auto=format&fit=crop'
),

(
    2,
    'Leather Ankle Boots',
    'Premium leather boots for all seasons.',
    22000.00,
    10,
    'Unisex',
    'https://images.unsplash.com/photo-1608667508764-33cf0726b13a?q=80&w=2080&auto=format&fit=crop'
);



CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    product_id INT NOT NULL,

    quantity INT DEFAULT 1,

    selected_color VARCHAR(50),

    selected_size VARCHAR(20),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_cart_users
    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE,

    CONSTRAINT fk_cart_products
    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE
);


CREATE TABLE inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    email VARCHAR(100) NOT NULL,

    subject VARCHAR(200) NOT NULL,

    message TEXT NOT NULL,

    status ENUM('Open','In Progress','Resolved')
    DEFAULT 'Open',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);



CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    order_number VARCHAR(50) NOT NULL UNIQUE,

    total_amount DECIMAL(10,2) NOT NULL,

    status ENUM('Pending','Processing','Shipped','Delivered','Cancelled')
    DEFAULT 'Pending',

    shipping_address TEXT NOT NULL,

    billing_address TEXT NOT NULL,

    payment_method VARCHAR(50)
    DEFAULT 'Cash on Delivery',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_orders_users
    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE
);



CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,

    order_id INT NOT NULL,

    product_id INT NOT NULL,

    quantity INT NOT NULL,

    price_at_purchase DECIMAL(10,2) NOT NULL,

    selected_color VARCHAR(50),

    selected_size VARCHAR(20),

    CONSTRAINT fk_order_items_orders
    FOREIGN KEY (order_id)
    REFERENCES orders(id)
    ON DELETE CASCADE,

    CONSTRAINT fk_order_items_products
    FOREIGN KEY (product_id)
    REFERENCES products(id)
);


CREATE TABLE product_attributes (
    id INT AUTO_INCREMENT PRIMARY KEY,

    product_id INT NOT NULL,

    size VARCHAR(20) NOT NULL,

    color VARCHAR(50) NOT NULL,

    stock INT DEFAULT 0,

    CONSTRAINT fk_product_attributes_products
    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE
);

-- =========================================
-- TABLE: product_images
-- =========================================

CREATE TABLE product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,

    product_id INT NOT NULL,

    image_url VARCHAR(1000) NOT NULL,

    color VARCHAR(50),

    is_primary TINYINT(1) DEFAULT 0,

    CONSTRAINT fk_product_images_products
    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE
);

-- =========================================
-- TABLE: reviews
-- =========================================

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    product_id INT NOT NULL,

    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),

    comment TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_reviews_users
    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE,

    CONSTRAINT fk_reviews_products
    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE
);

-- =========================================
-- TABLE: wishlist
-- =========================================

CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    product_id INT NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_wishlist_users
    FOREIGN KEY (user_id)
    REFERENCES users(id)
    ON DELETE CASCADE,

    CONSTRAINT fk_wishlist_products
    FOREIGN KEY (product_id)
    REFERENCES products(id)
    ON DELETE CASCADE
);
UPDATE admins
SET password = 'admin123'
WHERE username = 'admin';