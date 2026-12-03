<?php
    if (! defined('_CODE')) {
    die('Access dennied...');

    }

    $filterAll = filter();
    if(!empty($filterAll['id'])){
        $userId = $filterAll['id'];


        //kiểm tra xem userId có tồn tại trong database không
        //Nếu tồn tại=> lấy ra thông tin người dùng
        //Nếu không tồn tại => trả về trang list
        $userDetail = oneRaw("SELECT * FROM users WHERE id='$userId'");
        if(!empty($userDetail)){
            setFlashData('user-detail', $userDetail);
        }else{
            redirect('?module=users&action=list');
        }

    }

    if (isPost()) {
    $filterAll = filter();
    $errors    = [];

    //validate fullname: bat buoc phai nhap
    if (empty($filterAll['fullname'])) {
        $errors['fullname']['required'] = 'Ho ten bat buoc phai nhap.';
    } else {
        if (strlen($filterAll['fullname']) < 5) {
            $errors['fullname']['min'] = 'Ho ten phai co it nhat 5 ky tu.';
        }
    }

    //validate email: bat buoc phai nhap, kiem tra dung dinh dang hay chua, email ton tai trong csdl chua;
    if (empty($filterAll['email'])) {
        $errors['email']['required'] = 'Email bat buoc phai nhap.';
    } else {
        $email = $filterAll['email'];
        $sql   = "SELECT id FROM users WHERE email = '$email' AND id <> $userId";
        if (getRaws($sql) > 0) {
            $errors['email']['uniqued'] = 'Email da ton tai.';
        }
    }

    //validate so dien thoai: kiem tra so dien thoaii co dung dinh dang khoong
    if (empty($filterAll['phone'])) {
        $errors['phone']['required'] = 'so dien thoai bat buoc phai nhap.';
    } else {
        if (! isPhone($filterAll['phone'])) {
            $errors['phone']['isPhone'] = 'so dien thoai khong hop le.';
        }
    }

    
    //validate confirm_password: bat buoc  nhap, giong voi passoword da nhap
 // Validate password
        if (!empty($filterAll['password'])) {
            if (empty($filterAll['password_confirm'])) {
                $errors['password_confirm']['required'] = 'Vui lòng nhập lại mật khẩu.';
            } else {
                if ($filterAll['password'] != $filterAll['password_confirm']) {
                    $errors['password_confirm']['match'] = 'Mật khẩu nhập lại không đúng.';
                }
            }
        }

    if (empty($errors)) {
        //xu ly Update
        $dataUpdate  = [
            'fullname'    => $filterAll['fullname'],
            'email'       => $filterAll['email'],
            'phone'       => $filterAll['phone'],
            'status' => $filterAll['status'],
            'create_at'   => date('Y-m-d H:i:s'),

        ];
        if(!empty($filterAll['password'])){
            $dataUpdate = password_hash($filterAll['password'],PASSWORD_DEFAULT);
        }
        $condition = "id = $userId";
        $UpdateStatus = update('users', $dataUpdate, $condition);
        if($UpdateStatus) {

                setFlashData('smg', 'Update người dùng mới thành công!!');
                setFlashData('smg_type', 'success');
        } else {
            setFlashData('smg', 'Hệ thống đang lỗi, vui lòng thử lại sau!!');
            setFlashData('smg_type', 'danger');
            
        }
    } else {

        setFlashData('smg', 'vui long kiem tra lai du lieu!!');
        setFlashData('smg_type', 'danger');
        setFlashData('errors', $errors);
        setFlashData('old', $filterAll);
       
    }
         redirect('?module=users&action=edit&id='.$userId);

    }
    $data = [
    'pageTitle' => 'Update người dùng',
    ];
    layouts('header-login', $data);

    $smg      = getFlashData('smg');
    $smg_type = getFlashData('smg_type');
    $errors   = getFlashData('errors');
    $old      = getFlashData('old');
    $userDetail = getFlashData('user-detail');
    if(!empty($userDetail)){
        $old = $userDetail;
    }
    

?>

<div class="container">
    <div class="row" style=" margin: 50px auto; ">
        <h2 class="text-center text-uppercase">Update người dùng</h2>
        <?php
            if (! empty($smg)) {
                getSmg($smg, $smg_type);
            }
        ?>
        <form action="" method="post">
            <div class="row">
                <div class="col">
                    <div class="form-group mg-form">
                        <label for="">Họ tên</label>
                        <input name="fullname" type="text" class="form-control" placeholder="Nhập họ tên" value="<?php
                                                                                                              echo old('fullname', $old);
                                                                                                              ?>">
                        <?php
                    echo form_error('fullname', '<span class="error">', '</span>', $errors);
                        ?>
                    </div>
                    <div class="form-group mg-form">
                        <label for="">Email</label>
                        <input name="email" type="email" class="form-control" placeholder="Địa chỉ email" value="<?php
                                                                                                              echo old('email', $old);
                                                                                                              ?>">
                        <?php
                    echo form_error('email', '<span class="error">', '</span>', $errors);
                        ?>
                    </div>
                    <div class="form-group mg-form">
                        <label for="">Số điện thoại</label>
                        <input name="phone" type="text" class="form-control" placeholder="Nhập số điện thoại"
                            value="<?php
                                                                                                                      echo old('phone', $old);
                                                                                                                      ?>">
                        <?php
                    echo form_error('phone', '<span class="error">', '</span>', $errors);
                        ?>
                    </div>
                </div>

                <div class="col">
                    <div class="form-group mg-form">
                        <label for="">Password</label>
                        <input name="password" type="text" class="form-control"
                            placeholder="Nhập mật khẩu (Không nhập nếu không thay đổi)">
                        <?php
                    echo form_error('password', '<span class="error">', '</span>', $errors);
                        ?>
                    </div>
                    <div class="form-group mg-form">
                        <label for="">Nhập lại password</label>
                        <input name="password_confirm" type="text" class="form-control"
                            placeholder="Nhập lại mật khẩu (Không nhập nếu không thay đổi)">
                        <?php
                    echo form_error('password_confirm', '<span class="error">', '</span>', $errors);
                        ?>
                    </div>

                    <div class="form-group mg-form">
                        <label for="">Trạng thái</label>
                        <select class="form-control" name="status" id="">
                            <option value="0" <?php echo (old('status', $old) == 0 ) ? 'selected' :false; ?>>Chưa kích
                                hoạt</option>
                            <option value="1" <?php echo (old('status', $old) == 1 ) ? 'selected' :true; ?>>Đã kích hoạt
                            </option>
                        </select>
                    </div>
                </div>

            </div>

            <input type="hidden" name="id" value="<?php echo $userId; ?>">
            <button type="submit" class="btn-user mg-btn mg-form btn btn-primary btn-block">Update người dùng</button>
            <a class="btn-user mg-btn mg-form btn btn-success btn-block" href="?module=users&action=list">Quay lại</a>
            <hr>
        </form>
    </div>
</div>

<?php
layouts('footer-login');
?>