<?php
function addAction(){
    $id = (int) $_GET['id'];
    add_cart($id);
    header('Location: ' . base_url('?mod=cart&controller=index&action=show'));
    exit;
}
function showAction(){
    // B1 : Gọi hàm lấy danh sách giỏ hàng 
    $list = get_list_buy_cart();
    $data['cart_item'] = $list;
    $data['total'] = get_total_cart();
    $data['num_order'] = get_num_order_cart();
    load_view('show',$data);
}
function updateAction(){
    // Bước 1 : Lấy số lượng để update
    $qty = $_POST['qty'];
    // Bước 2 : Gọi hàm xử lý cập nhật
    update_cart($qty);
    header('Location: ' . base_url('?mod=cart&controller=index&action=show'));
    exit;
}
function delete_itemAction(){
    $id = (int) $_GET['id'];
    delete_cart_item($id);
    header('Location: ' . base_url('?mod=cart&controller=index&action=show'));
    exit;
}
function delete_allAction(){
    delete_cart();
    header('Location: ' . base_url('?mod=cart&controller=index&action=show'));
    exit;
}
?>