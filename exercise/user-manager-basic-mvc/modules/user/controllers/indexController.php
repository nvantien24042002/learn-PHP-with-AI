<?php
function construct(){
    load_model('index');
}

function indexAction(){
    if (!empty($_POST)) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $error = array();
        if (empty($username)) {
            $error['username'] = "Không được để trống trường này";
        } else if (!is_username($username)) {
            $error['username'] = "Username sai định dạng";
        }
        if (empty($password)) {
            $error['password'] = "Không được để trống mật khẩu";
        } else if (!is_password($password)) {
            $error['password'] = "Mật khẩu sai định dạng";
        }
        if(empty($error)){
            if(check_login($username,$password)){
                $_SESSION['is_login'] = true;
                $_SESSION['user_login'] = $username;
                if (isset($_POST['remember_me'])) {
                    $user = get_user_by_username($username);
                    $token = bin2hex(random_bytes(32));
                    set_remember_token($user['id'],$token);  
                    setcookie('remember_me',$token, time() + 3600, "/"); 
                }
                header('Location: ' . base_url('?mod=user&controller=index&action=welcome'));
                exit;
            }else{
                $error['login'] = "Tài khoản không tồn tại";
            }
        }
        $data['error'] = $error;
        load_view('index',$data);
    }else{
        load_view('index');   
    }
}
function welcomeAction() {
    $username = user_login();
    $user = get_user_by_username($username);
    $data['user'] = $user;
    load_view('welcome', $data);
}

function logoutAction() {
    if (!is_login()) {
        header('Location: ' . base_url('?mod=user&controller=index&action=index'));
        exit;
    }
    $username = user_login();                     
    $user = get_user_by_username($username);                        
    clear_remember_token($user['id']);  

    session_unset();
    session_destroy();
    setcookie('remember_me', '', time() - 3600, '/');

    header('Location: ' . base_url('?mod=user&controller=index&action=index'));
    exit;
}
?>