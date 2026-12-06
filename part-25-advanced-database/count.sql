-- 1️⃣ COUNT(*): đếm số dòng
SELECT COUNT(*) AS tong_san_pham FROM products;
-- -> Trả về một con số duy nhất
-- 2️⃣ Đếm có điều kiện: kết hợp WHERE
SELECT COUNT(*) FROM products WHERE price < 10000;
-- Đếm tất cả các sản phẩm có giá dưới 10000
-- 3️⃣ Đặt tên cho kết quả: AS
SELECT COUNT(*) FROM products WHERE name LIKE '%Bia%';
-- 4️⃣ Đếm giá trị khác nhau: COUNT(DISTINCT ...)
SELECT COUNT(DISTINCT price) FROM products;

SELECT COUNT
-- Đếm số sản phẩm giá từ 10.000 đến 12.000

SELECT COUNT(*) FROM products WHERE price BETWEEN 10000 AND 12000;