<?php
require_once("../ketnoi.php"); require_once("../ham_chung.php");
$ten=trim($_POST["Ten_Dang_Nhap"]??""); $mat_khau=$_POST["Mat_Khau"]??"";
$stmt=mysqli_prepare($conn,"SELECT Ma_TV,Ten_Dang_Nhap,Mat_Khau,Ho_Ten FROM thanhvien WHERE (Ten_Dang_Nhap=? OR Email=?) AND Vai_Tro='khach_hang' LIMIT 1");
mysqli_stmt_bind_param($stmt,"ss",$ten,$ten); mysqli_stmt_execute($stmt); $tv=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if($tv && password_verify($mat_khau,$tv["Mat_Khau"])){session_regenerate_id(true);$_SESSION["ma_thanh_vien"]=$tv["Ma_TV"];$_SESSION["ten_thanh_vien"]=$tv["Ho_Ten"];thong_bao("Đăng nhập thành công.");chuyen_trang("trang_chu.php");}
thong_bao("Thông tin đăng nhập không chính xác.","danger");chuyen_trang("dang_nhap.php");
?>