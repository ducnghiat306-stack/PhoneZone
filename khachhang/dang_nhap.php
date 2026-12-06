<?php
require_once("../ham_chung.php"); $ten_trang="Đăng nhập"; require("dau_trang.php");
?>
<div class="customer-form"><h2>Đăng nhập</h2><p class="text-muted">Đăng nhập để tiếp tục mua sắm.</p>
<form action="xu_ly_dang_nhap.php" method="post"><div class="mb-3"><label class="form-label">Tên đăng nhập hoặc email</label><input class="form-control" name="Ten_Dang_Nhap" required></div><div class="mb-3"><label class="form-label">Mật khẩu</label><input class="form-control" type="password" name="Mat_Khau" required></div><button class="btn btn-primary w-100">Đăng nhập</button></form><p class="text-center mt-3 mb-0">Chưa có tài khoản? <a href="dang_ky.php">Đăng ký ngay</a></p></div>
<?php require("cuoi_trang.php"); ?>