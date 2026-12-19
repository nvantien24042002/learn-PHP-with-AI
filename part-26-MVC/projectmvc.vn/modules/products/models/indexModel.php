<?php
function get_list_products() {
    $result = db_fetch_array("SELECT * FROM `products`");
    return $result;
}
function insert_product($data){
    return db_insert('products',$data);
}
function get_product_by_id($id) {
    $id = (int)$id;
    $item = db_fetch_row("SELECT * FROM `products` WHERE `product_id` = {$id}");
    return $item;
}

function update_product($id, $data) {
    $id = (int)$id;
    $where = "product_id = {$id}";
    return db_update('products', $data, $where);
}

function editAction() {
    if (!empty($_POST)) {
        $id =(int)$_POST['id'];                          
        $data = array(
            'name' => $_POST['name'],
            'price' => $_POST['price'],
            'num_stock' => $_POST['num_stock']
        );
        update_product($id, $data);
        header('Location: ' . base_url('?mod=products&controller=index&action=index'));
        exit;
    } else {
        $id = $_GET['id'];                          
        $product = get_product_by_id($id);                     
        $data['product'] = $product;
        load_view('edit', $data);
    }
}
?>