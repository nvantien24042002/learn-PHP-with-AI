<?php
function get_list_products() {
    $result = db_fetch_array("SELECT * FROM `products`");
    return $result;
}
function insert_product($data){
    return db_insert('products',$data);
}
function addAction() {
    if (!empty($_POST)) {
        $data = array(
            'name' => $_POST['name'],
            'price' => $_POST['price'],
            'num_stock' => $_POST['num_stock']
        )
        insert_product($data)
        header('Location: ' . base_url('?mod=products&controller=index&action=index'));
        exit;
    } else {
        load_view('add');
    }
}
?>