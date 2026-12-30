<?php
function list_by_catAction(){
    $cat_id = (int)$_GET['cat_id'];
    $data['infor_cat'] = get_infor_cat($cat_id);
    $data['list_item'] = get_list_product_by_cat_id($cat_id);
    load_view('list_by_cat', $data);
}
function detailAction(){
    $id = (int)$_GET['id'];
    $data['product_detail'] = get_product_by_id($id);
    load_view('detail',$data);
}
?>