<?php
function get_list_product_by_cat_id($cat_id){
    $cat_id = (int)$cat_id;
    $sql = "SELECT * FROM `products` WHERE `cat_id` = {$cat_id}";
    return db_fetch_array($sql);
}
function get_product_by_id($id){
    $id = (int) $id;
    $sql = "SELECT * FROM `products` WHERE `id` = {$id}";
    return db_fetch_row($sql);
}
?>