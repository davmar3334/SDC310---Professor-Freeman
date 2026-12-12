-- online_store.sql
-- Vintage Pull Tab Beer Can Store
-- Author: Dave Martinez

CREATE DATABASE IF NOT EXISTS online_store;
USE online_store;

DROP TABLE IF EXISTS products;

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    cost DECIMAL(10,2) NOT NULL
);

INSERT INTO products (name, description, cost) VALUES
('Schmidt Beer Pull Tab Can', 'Classic 1970s Schmidt pull-tab can in excellent condition with original graphics.', 24.99),
('Hamm’s Beer Pull Tab Can', 'Vintage Hamm’s “From the Land of Sky Blue Waters” pull-tab can, minor wear.', 19.50),
('Pabst Blue Ribbon Pull Tab', 'Original PBR pull-tab can from the early 1970s, complete with tab.', 22.00),
('Schlitz Pull Tab Can', 'Rare Schlitz “The Beer That Made Milwaukee Famous” pull-tab can.', 28.75),
('Old Milwaukee Pull Tab', 'Well-preserved Old Milwaukee pull-tab can with bright original colors.', 17.25),
('Coors Banquet Pull Tab', 'Early Coors Banquet pull-tab can, hard-to-find regional release.', 32.00),
('Falstaff Beer Pull Tab', 'Vintage Falstaff pull-tab can with classic label design.', 18.99),
('Blatz Beer Pull Tab Can', 'Nice Blatz pull-tab can from the 1960s–70s era.', 21.50);
