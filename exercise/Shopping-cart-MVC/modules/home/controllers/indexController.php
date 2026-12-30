<?php
function indexAction(){
    $data['list_mobile'] = get_list_product_by_cat_id(1);
    $data['list_macbook'] = get_list_product_by_cat_id(2);
    $data['infor_cat_mobile'] = get_infor_cat(1);
    $data['infor_cat_macbook'] = get_infor_cat(2);
    load_view('index',$data);
}
?>