<?php
require_once("../ketnoi.php"); require_once("../ham_chung.php");
if(!isset($_SESSION["ma_thanh_vien"])){thong_bao("Bạn cần đăng nhập để thêm sản phẩm vào giỏ hàng.","warning");chuyen_trang("dang_nhap.php");}
$id=(int)($_GET["id"]??0); $stmt=mysqli_prepare($conn,"SELECT So_Luong_Ton FROM dien_thoai WHERE Ma_DT=? AND Trang_Thai='dang_ban'"); mysqli_stmt_bind_param($stmt,"i",$id); mysqli_stmt_execute($stmt); $sp=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$sp||$sp["So_Luong_Ton"]<1){thong_bao("Sản phẩm hiện không có sẵn.","danger");chuyen_trang("trang_chu.php");}
$tv=(int)$_SESSION["ma_thanh_vien"];
$stmt=mysqli_prepare($conn,"INSERT INTO gio_hang(Ma_TV,Ma_DT,So_Luong) VALUES(?,?,1) ON DUPLICATE KEY UPDATE So_Luong=So_Luong+1"); mysqli_stmt_bind_param($stmt,"ii",$tv,$id); mysqli_stmt_execute($stmt);
thong_bao("Đã thêm sản phẩm vào giỏ hàng."); chuyen_trang("gio_hang.php");
?>