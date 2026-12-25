<?php
//Triệu gọi đến file xử lý thông qua request

$request_path = MODULESPATH . DIRECTORY_SEPARATOR . get_module() . DIRECTORY_SEPARATOR . 'controllers' . DIRECTORY_SEPARATOR . get_controller().'Controller.php';

if (file_exists($request_path)) {
    require $request_path;
} else {
    echo "Không tìm thấy:$request_path ";
    exit;
}
$is_public_page = (get_module() == 'user' && (get_action() == 'index' || get_action() == 'logout'));
if (!is_login() && !$is_public_page) {
    header('Location: ' . base_url('?mod=user&controller=index&action=index'));
    exit;
}
$action_name = get_action().'Action';

call_function(array('construct', $action_name));


