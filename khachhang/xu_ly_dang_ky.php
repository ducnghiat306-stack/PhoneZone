<?php
require_once("../ketnoi.php"); require_once("../ham_chung.php");
$ho_ten=trim($_POST["Ho_Ten"]??""); $ten=trim($_POST["Ten_Dang_Nhap"]??""); $email=trim($_POST["Email"]??""); $mat_khau=$_POST["Mat_Khau"]??"";
if($ho_ten===""||$ten===""||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($mat_khau)<6){thong_bao("Thông tin đăng ký chưa hợp lệ.","danger");chuyen_trang("dang_ky.php");}
$hash=password_hash($mat_khau,PASSWORD_DEFAULT);
mysqli_begin_transaction($conn);
try{
    $stmt=mysqli_prepare($conn,"INSERT INTO thanhvien(Ten_Dang_Nhap,Mat_Khau,Ho_Ten,Email,Vai_Tro) VALUES(?,?,?,?, 'khach_hang')");
    mysqli_stmt_bind_param($stmt,"ssss",$ten,$hash,$ho_ten,$email); mysqli_stmt_execute($stmt); $ma_tv=mysqli_insert_id($conn);
    $stmt=mysqli_prepare($conn,"INSERT INTO khach_hang(Ma_TV,Ho_Ten,Email) VALUES(?,?,?)"); mysqli_stmt_bind_param($stmt,"iss",$ma_tv,$ho_ten,$email); mysqli_stmt_execute($stmt);
    mysqli_commit($conn); $_SESSION["ma_thanh_vien"]=$ma_tv; $_SESSION["ten_thanh_vien"]=$ho_ten; thong_bao("Đăng ký tài khoản thành công."); chuyen_trang("trang_chu.php");
}catch(Throwable $e){mysqli_rollback($conn);thong_bao("Tên đăng nhập hoặc email đã được sử dụng.","danger");chuyen_trang("dang_ky.php");}
?>