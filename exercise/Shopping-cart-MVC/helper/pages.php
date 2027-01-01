<?php
function get_page_by_id($id){
    $id = (int) $id;
    $sql = "SELECT * FROM `pages` WHERE `id` = {$id}";
    $item = db_fetch_row($sql);
    return $item;
}
?>