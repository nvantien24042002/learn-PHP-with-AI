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


