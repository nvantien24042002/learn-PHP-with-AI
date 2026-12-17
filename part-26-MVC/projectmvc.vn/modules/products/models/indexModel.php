<?php
function get_list_products() {
    $result = db_fetch_array("SELECT * FROM `products`");
    return $result;
}
function insert_product($data){
    return db_insert('products',$data);
}
?>