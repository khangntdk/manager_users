<?php
if(!defined('_CODE')){
    die('Access dennied...');
}

//kiểm tra id trong database-> tồn tại -> tiến hành xóa
//xóa dữ liệu bảng login token -> xóa dữ liệu bảng users
$filterAll = filter();
if(!empty($filterAll['id'])){
    $userId = $filterAll['id'];
    $userDetail = getRaw("SELECT * FROM users WHERE id='$userId'");
    if(!empty($userDetail)){
        $deleteToken = delete('login_token', "user_id = $userId");
        if($deleteToken){
            $deleteUser = delete('users', "id = $userId");
            if($deleteUser){
                setFlashData('smg', 'Xóa người dùng thành công!');
                setFlashData('smg_type', 'success');
            }else{
                setFlashData('smg', 'Lỗi hệ thống');
                setFlashData('smg_type', 'danger');
            }
        }
    }else{
        setFlashData('smg', 'Người dùng không tồn tại!');
        setFlashData('smg_type', 'danger');
    }
}else{
    setFlashData('smg', 'Liên kết không tồn tại!');
    setFlashData('smg_type', 'danger');
}

redirect('?module=users&action=list');