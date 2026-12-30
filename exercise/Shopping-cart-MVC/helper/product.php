<?php
function get_list_product_by_cat_id($cat_id){
    $cat_id = (int)$cat_id;
    $sql = "SELECT * FROM `products` WHERE `cat_id` = {$cat_id}";
    $items = db_fetch_array($sql);
    foreach ($items as &$item){
        $item['url'] = "?mod=product&controller=index&action=detail&id={$item['id']}";
    }
    return $items;
}
function get_product_by_id($id){
    $id = (int) $id;
    $sql = "SELECT * FROM `products` WHERE `id` = {$id}";
    $item = db_fetch_row($sql);
    $item['url'] = "?mod=product&controller=index&action=detail&id={$item['id']    }";
    $item['url_add_cart'] = "?mod=cart&controller=index&action=add&id={$item['id']}";
    return $item;
}
?>