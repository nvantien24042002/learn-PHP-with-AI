<?php
require __DIR__ . '/helper/cart.php';

// '5' = có trong giỏ, '' = thiếu id, '999' = id lạ
foreach (['5', '', '999'] as $id) {
    $_SESSION['cart']['buy'] = [
        5 => ['qty' => 1, 'sub_total' => 200000],
        8 => ['qty' => 1, 'sub_total' => 50000],
    ];
    update_infor_cart();

    delete_cart_item($id);

    $count = count($_SESSION['cart']['buy']);
    $total = $_SESSION['cart']['info']['total'];
    echo "Xóa id '$id' -> còn $count món, total = $total<br>";
}