<?php
function add_cart($id) {
    $item = get_product_by_id($id);
    $qty = 1;
    if (isset($_SESSION['cart']['buy']) && array_key_exists($id, $_SESSION['cart']['buy'])) {
        $qty = $_SESSION['cart']['buy'][$id]['qty'] + 1;
    }
    $_SESSION['cart']['buy'][$id] = array(
        'id' => $item['id'], 'product_title' => $item['product_title'], 'price' => $item['price'],
        'product_thumb' => $item['product_thumb'], 'code' => $item['code'], 'qty' => $qty,
        'sub_total' => $item['price'] * $qty,
    );
}
?>