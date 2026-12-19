<?php
function construct() {
    load_model('index');
}

function indexAction() {
    load('helper','format');
    $list_products = get_list_products();
    $data['list_products'] = $list_products;
    load_view('index', $data);
}
function addAction() {
    if (!empty($_POST)) {
        $data = array(
            'name' => $_POST['name'],
            'price' => $_POST['price'],
            'num_stock' => $_POST['num_stock']
        );
        insert_product($data);
        header('Location: ' . base_url('?mod=products&controller=index&action=index'));
        exit;
    } else {
        load_view('add');
    }
}
?>