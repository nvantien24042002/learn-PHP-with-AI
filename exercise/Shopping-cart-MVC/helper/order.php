<?php
function create_order($infor_user,$list_product_order){
    $order_id = db_insert('orders', [
        'customer_name'    => $infor_user['fullname'],
        'customer_phone'   => $infor_user['tel'],
        'shipping_address' => $infor_user['address'],
        'customer_email'   => $infor_user['email'],
        'payment_method'   => $infor_user['payment_method'],
        'total_amount'     => $infor_user['total'],
    ]);
    foreach ($list_product_order as $item) {
        db_insert('order_items', [
            'order_id'   => $order_id,
            'product_id' => $item['id'],
            'quantity'   => $item['qty'],
            'price'      => $item['price'],
        ]);
    }
    return $order_id;
}
?>