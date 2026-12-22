-- Giá tăng dần 
SELECT id, name, price FROM products
ORDER BY price ASC;
-- Giá giảm dần 
SELECT id, name, price FROM products
ORDER BY price DESC;
-- 3 sản phẩm rẻ nhất 
SELECT id, name, price FROM products
ORDER BY price ASC
LIMIT 3;
-- 1 sản phẩm đắt nhất 
SELECT id, name, price FROM products
ORDER BY price DESC
LIMIT 1;
-- Các loại bia giá giảm dần
SELECT id, name, price FROM products
WHERE name LIKE '%Bia%'
ORDER BY price DESC;
-- Giá tăng dần, cùng giá thì tên A → Z
SELECT id, name, price FROM products
ORDER BY price ASC, name ASC;