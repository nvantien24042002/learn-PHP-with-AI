-- Câu 1: Tên bắt đầu bằng chữ "S" (3 dòng)
-- LIKE 'S%' : bắt đầu bằng chữ S ở sau tự do
SELECT id, name, price FROM products WHERE name LIKE 'S%';
-- LIKE '%S%' : chữ S đứng ở đâu cũng được
-- LIKE '%s' : kết thúc bằng chữ s
-- Câu 2: Tên bắt đầu bằng "Nước" (2 dòng)
SELECT id, name, price FROM products WHERE name LIKE 'Nước%';
-- Câu 3: Tên chứa "Bia" và kết thúc bằng "ml" (2 dòng)
SELECT id, name, price FROM products WHERE name LIKE '%Bia%' and name LIKE '%ml';
-- Câu 4: Tên chứa "lon" nhưng không chứa "Long" (5 dòng)
SELECT id, name, price FROM products WHERE name LIKE '%lon%' and name NOT LIKE '%long%';
-- Câu 5 : Tên chứa Bia hoặc nước và giá trên 15.000
WHERE (name LIKE '%Bia%' OR name LIKE '%Nước%') AND price >= 15000
-- Câu 6: Giá dưới 8.000, hoặc (trà và giá từ 12.000) (4 dòng)
-- ⚠️ "dưới 8.000" → dùng <, nên Sữa tươi giá đúng 8.000 KHÔNG được lấy
SELECT id, name, price FROM products
WHERE price < 8000 OR (name LIKE '%Trà%' AND price >= 12000);
-- Câu 3: Giá KHÔNG nằm trong khoảng 9.000 – 20.000 (6 dòng)
SELECT id, name, price FROM products
WHERE price NOT BETWEEN 9000 AND 20000;