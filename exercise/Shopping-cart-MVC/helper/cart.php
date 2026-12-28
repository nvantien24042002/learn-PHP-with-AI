<?php
// Giới hạn số lượng tối đa của mỗi sản phẩm trong giỏ
const MAX_QTY_PER_ITEM = 99;

    function add_cart($id) {
        $item = get_product_by_id($id);
        // B1 : Kiểm tra xem sản phẩm có tồn tại hay không 
        if (empty($item)) {
            return;
        }
        $qty = 1;
        if (isset($_SESSION['cart']['buy']) && array_key_exists($id, $_SESSION['cart']['buy'])) {
            $qty = $_SESSION['cart']['buy'][$id]['qty'] + 1;
            }
        // B2 : Kiểm tra xem sản phẩm có vượt giới hạn trong giỏ hàng hay không 
        if ($qty > MAX_QTY_PER_ITEM) {
            return;
        }
        $_SESSION['cart']['buy'][$id] = array(
            'id' => $item['id'], 'product_title' => $item['product_title'], 'price' => $item['price'],
            'product_thumb' => $item['product_thumb'], 'code' => $item['code'], 'qty' => $qty,
            'sub_total' => $item['price'] * $qty,
        );
    }
    function update_infor_cart(){
        $num_order = 0;
        $total = 0;
        if (!empty($_SESSION['cart']['buy'])) {
            foreach ($_SESSION['cart']['buy'] as $item) {
                $num_order += $item['qty'];
                $total += $item['sub_total'];
            }
        }
        $_SESSION['cart']['info'] = array(
            'num_order' => $num_order,
            'total' => $total
        );
    }
    function get_list_buy_cart(){
        if (isset($_SESSION['cart']['buy'])) {
            foreach($_SESSION['cart']['buy'] as &$item){
                $item['url'] = "?mod=product&controller=index&action=detail&id={$item['id']}";
                $item['url_delete_cart']="?mod=cart&controller=index&action=delete_item&id={$item['id']}";
            }
            return $_SESSION['cart']['buy'];
        }
    }
    function get_num_order_cart() {
        if (isset($_SESSION['cart']['info']['num_order'])) {
            return $_SESSION['cart']['info']['num_order'];
        }
        return 0;
    }
    function get_total_cat(){
        if (isset($_SESSION['cart'])) {
            return $_SESSION['cart']['info']['total'];
        }
    }
    function delete_cart_item($id){
        if (!empty($id)) {
            unset($_SESSION['cart']['buy'][$id]);
            update_infor_cart();
        }else{
            unset($_SESSION['cart']['buy']);
        }
    }
    function delete_cart() {
        if (isset($_SESSION['cart'])) {
            unset($_SESSION['cart']['buy']);
        }
        update_infor_cart();
    }
    function update_cart($qty) {
        foreach ($qty as $id => $new_qty) {
        // B1 : sản phẩm phải có trong giỏ hàng 
        if (!isset($_SESSION['cart']['buy'][$id])) {
            continue;
        }
        // Bước 2: số lượng phải là số nguyên từ 1 đến MAX_QTY_PER_ITEM
        $new_qty = filter_var($new_qty, FILTER_VALIDATE_INT);
        if ($new_qty === false || $new_qty < 1 || $new_qty > MAX_QTY_PER_ITEM) {
            continue;
        }
            $_SESSION['cart']['buy'][$id]['qty'] = $new_qty;
            $_SESSION['cart']['buy'][$id]['sub_total'] = $new_qty * $_SESSION['cart']['buy'][$id]['price'];
        }
        update_infor_cart();
    }
?>