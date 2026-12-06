<?php
require_once("../ham_chung.php");
if (isset($_SESSION["ma_quan_tri"])) chuyen_trang("trang_chu.php");
?>
<!DOCTYPE html>
<html lang="vi"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Đăng nhập quản trị | PhoneZone</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="../css/giao_dien.css" rel="stylesheet">
</head><body class="login-page">
<div class="login-box">
    <div class="login-logo"><i class="bi bi-phone-fill"></i></div>
    <h2>PhoneZone</h2><p class="text-muted mb-4">ĐĂNG NHẬP QUẢN TRỊ VIÊN</p>
    <?php hien_thi_thong_bao(); ?>
    <form action="xu_ly_dang_nhap.php" method="post">
        <div class="mb-3 text-start"><label class="form-label">Tên đăng nhập</label><input class="form-control" name="Ten_Dang_Nhap" required autofocus></div>
        <div class="mb-3 text-start"><label class="form-label">Mật khẩu</label><input class="form-control" type="password" name="Mat_Khau" required></div>
        <button class="btn btn-primary w-100 py-2">Đăng nhập</button>
    </form>
    <div class="small text-muted mt-3">Tài khoản mẫu: admin / Admin@123</div>
    <a href="../khachhang/trang_chu.php" class="d-block mt-3">← Về trang cửa hàng</a>
</div>
</body></html>