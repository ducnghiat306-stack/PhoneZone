<?php
require_once("../ketnoi.php");
require_once("../ham_chung.php");

$ten = trim($_POST["Ten_Dang_Nhap"] ?? "");
$mat_khau = $_POST["Mat_Khau"] ?? "";

$stmt = mysqli_prepare($conn, "SELECT Ma_TV, Ten_Dang_Nhap, Mat_Khau, Ho_Ten FROM thanhvien WHERE Ten_Dang_Nhap=? AND Vai_Tro='quan_tri' LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $ten);
mysqli_stmt_execute($stmt);
$quan_tri = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($quan_tri && password_verify($mat_khau, $quan_tri["Mat_Khau"])) {
    session_regenerate_id(true);
    $_SESSION["ma_quan_tri"] = $quan_tri["Ma_TV"];
    $_SESSION["ten_quan_tri"] = $quan_tri["Ho_Ten"];
    thong_bao("Đăng nhập thành công.");
    chuyen_trang("trang_chu.php");
}
thong_bao("Tên đăng nhập hoặc mật khẩu không đúng.", "danger");
chuyen_trang("dang_nhap.php");
?>