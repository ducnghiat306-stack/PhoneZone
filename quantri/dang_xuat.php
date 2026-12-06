<?php
require_once("../ham_chung.php");
unset($_SESSION["ma_quan_tri"], $_SESSION["ten_quan_tri"]);
thong_bao("Bạn đã đăng xuất khỏi trang quản trị.");
chuyen_trang("../khachhang/trang_chu.php");
?>