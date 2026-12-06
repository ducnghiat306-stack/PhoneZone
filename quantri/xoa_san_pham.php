<?php
require_once("kiem_tra.php"); require_once("../ketnoi.php"); require_once("../ham_chung.php");
$id=(int)($_GET["id"]??0);
$stmt=mysqli_prepare($conn,"DELETE FROM dien_thoai WHERE Ma_DT=?"); mysqli_stmt_bind_param($stmt,"i",$id);
if(mysqli_stmt_execute($stmt)){thong_bao("Đã xóa sản phẩm.");}else{thong_bao("Không thể xóa sản phẩm đã phát sinh giao dịch.","danger");}
chuyen_trang("san_pham.php");
?>