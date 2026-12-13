USE inventory_db;

-- Demo account for admin(username: admin, password: Admin@12345)
INSERT INTO users (username, password, role)
VALUES ('admin', '$2y$12$2YmttiBSlnRu8JJ3aZegqOdgzF3LJVty6ALVD9bPodhJ2mx1/HkbO', 'admin');

INSERT INTO products (product_code, product_name, category, quantity, unit_price, low_stock_threshold) VALUES
('PRD-001','Wireless Mouse','Electronics',25,12000.00,5),
('PRD-002','USB Keyboard','Electronics',8,18000.00,5),
('PRD-003','Laptop Stand','Accessories',3,35000.00,5),
('PRD-004','Notebook','Stationery',60,2500.00,10),
('PRD-005','Desk Lamp','Office',12,22000.00,5);
