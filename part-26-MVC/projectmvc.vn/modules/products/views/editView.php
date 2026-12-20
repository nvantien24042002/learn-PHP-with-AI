<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm</title>
</head>
<body>
    <h1>Sửa sản phẩm</h1>
    <form action="" method="post">
        <!-- (1) -->
        <label>Tên sản phẩm:</label>
        <input type="text" name="name" value="<?php echo $product['name']; ?>"><br>
        <!-- (2) -->
        <label>Giá sản phẩm:</label>
        <input type="number" name="price" value="<?php echo $product['price']; ?>"><br>
        <!-- (2) -->
        <label>Số lượng sản phẩm:</label>
        <input type="number" name="num_stock" value="<?php echo $product['num_stock']; ?>"><br>
        <input type="hidden" name="id" value="<?php echo $product['product_id']; ?>">
        <input type="submit" value="Lưu">
    </form>
</body>
</html>
