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
