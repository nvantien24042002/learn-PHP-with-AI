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
?>