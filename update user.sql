DESCRIBE users;
ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'customer';
UPDATE users SET role = 'admin' WHERE is_admin = 1;
UPDATE users SET role = 'customer' WHERE is_admin = 0 OR role IS NULL;