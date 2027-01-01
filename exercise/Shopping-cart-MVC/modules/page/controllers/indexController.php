<?php
function detailAction(){
    $id = (int) $_GET['id'];
    $data['page'] = get_page_by_id($id);
    load_view('detail', $data);
}
?>