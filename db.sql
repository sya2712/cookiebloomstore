CREATE TABLE users (
    id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password CHAR(64) NOT NULL,
    is_admin TINYINT(1) DEFAULT 0, -- 0: Pelanggan, 1: Admin
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    stock INT(11) NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT 'uploads/default.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) UNSIGNED NOT NULL,   
    total_amount DECIMAL(10, 2) DEFAULT 0.00,
    status_order ENUM('Pending', 'Processing', 'Completed', 'Cancelled') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


CREATE TABLE order_items (
    id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11) UNSIGNED NOT NULL,
    product_id INT(11) UNSIGNED NOT NULL,
    qty INT(11) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

INSERT INTO users (name, email, password, is_admin) VALUES (
    'admin sya',
    'admin_sya@gmail.com',
    SHA2('27122006', 256),1
);

INSERT INTO users (name, email, password, is_admin) VALUES 
('ayiep', 'ayiep@gmail.com', SHA2('ayiep123', 256), 0), 
('yina', 'yina@gmail.com', SHA2('yina456', 256), 0),   
('mika', 'mika@gmail.com', SHA2('mika789', 256), 0); 

INSERT INTO products (name, price, stock, image)
VALUES 
('biscoff lava cookies', 18.50, 95, 'uploads/biscoff lava cookies.png'),      
('chocolate chip cookies', 15.00, 200, 'uploads/chocolate chip cookies.png'),  
('matcha cookies', 17.50, 70, 'uploads/matcha cookies.png'),                  
('rasberry white chocolate cookies', 19.90, 80, 'uploads/raspberry white chocolate cookies.png'), 
('red velvet cookies', 16.00, 150, 'uploads/red velvet cookies.png');           

INSERT INTO orders (user_id, total_amount, status_order) VALUES
(2, 33.50, 'Completed'),
(3, 35.00, 'Processing'), 
(4, 35.90, 'Pending'); 

INSERT INTO order_items (order_id, product_id, qty, price) VALUES
(1, 1, 1, 18.50),
(1, 2, 1, 15.00),
(2, 3, 2, 17.50),
(3, 4, 1, 19.90),
(3, 5, 1, 16.00);

