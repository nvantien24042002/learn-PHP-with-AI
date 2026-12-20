<?php
?>
<html>
    <head>
        <title>Danh sách sản phẩm</title>
        <meta charset="utf8"/>
    </head>
    <body>
        <h1>Danh sách sản phẩm</h1>
        <table border="1">
            <thead>
                <tr>
                    <td>STT</td>
                    <td>Tên Sản Phẩm</td>
                    <td>Giá Sản Phẩm</td>
                    <td>Số lượng còn lại</td>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($list_products)) {
                    $t = 0;
                    foreach ($list_products as $product) {
                        $t ++;
                        ?>
                        <tr>
                            <td><?php echo $t; ?></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo currency_format($product['price']); ?></td>
                            <td><?php echo $product['num_stock'] ?></td>
                            <td>
                                    <a href="?mod=products&controller=index&action=edit&id=<?php echo $product['product_id'] ?>">Sửa</a> | <a href="?mod=products&controller=index&action=delete&id=<?php echo $product['product_id'] ?>" onclick="return confirm('Bạn có muốn xóa không')">Xóa</a>
                            </td>
                        </tr>
                        <?php
                    }
                }
                ?>

            </tbody>
        </table>
    </body>
</html>
