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
function deleteAction() {
    $id = $_GET['id'];
    delete_product($id);
    header('Location: ' . base_url('?mod=products&controller=index&action=index'));
    exit;
}
?>