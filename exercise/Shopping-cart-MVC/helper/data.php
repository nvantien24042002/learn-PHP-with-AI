<?php

function show_array($data) {
    if (is_array($data)) {
        echo "<pre>";
        print_r($data);
        echo "<pre>";
    }
}
function get_list_categories(){
    $sql = "SELECT * FROM `categories`";
    return db_fetch_array($sql);
}
function get_infor_cat($cat_id){
    $cat_id = (int) $cat_id;
    $sql = "SELECT * FROM `categories` WHERE `id` = {$cat_id}";
    return db_fetch_row($sql);
}