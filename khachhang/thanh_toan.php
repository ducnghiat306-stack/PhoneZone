<?php
require_once("../ketnoi.php"); require_once("../ham_chung.php");
if(!isset($_SESSION["ma_thanh_vien"])){chuyen_trang("dang_nhap.php");}
$tv=(int)$_SESSION["ma_thanh_vien"];
$stmt=mysqli_prepare($conn,"SELECT g.So_Luong,d.Ten_DT,d.Don_Gia,d.So_Luong_Ton FROM gio_hang g JOIN dien_thoai d ON g.Ma_DT=d.Ma_DT WHERE g.Ma_TV=?");mysqli_stmt_bind_param($stmt,"i",$tv);mysqli_stmt_execute($stmt);$ds=mysqli_stmt_get_result($stmt);$tong=0;$so_sp=0;
while($r=mysqli_fetch_assoc($ds)){ $tong += $r["So_Luong"]*$r["Don_Gia"]; $so_sp++; }
if($so_sp===0){thong_bao("Giỏ hàng đang trống.","warning");chuyen_trang("gio_hang.php");}
$stmt=mysqli_prepare($conn,"SELECT Ho_Ten,Email,So_Dien_Thoai,Dia_Chi FROM khach_hang WHERE Ma_TV=? LIMIT 1");mysqli_stmt_bind_param($stmt,"i",$tv);mysqli_stmt_execute($stmt);$kh=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$ten_trang="Thông tin đặt hàng";require("dau_trang.php");
?>
<div class="customer-form wide"><h2>Xác nhận đơn hàng</h2><p class="text-muted">Vui lòng kiểm tra thông tin giao hàng trước khi đặt.</p>
<form action="xu_ly_dat_hang.php" method="post"><div class="mb-3"><label class="form-label">Họ tên người nhận</label><input class="form-control" name="Ho_Ten_Nhan" value="<?php echo hien_thi($kh["Ho_Ten"]??""); ?>" required></div><div class="mb-3"><label class="form-label">Số điện thoại</label><input class="form-control" name="So_Dien_Thoai" value="<?php echo hien_thi($kh["So_Dien_Thoai"]??""); ?>" required></div><div class="mb-3"><label class="form-label">Địa chỉ giao hàng</label><textarea class="form-control" name="Dia_Chi" required><?php echo hien_thi($kh["Dia_Chi"]??""); ?></textarea></div><div class="mb-3"><label class="form-label">Phương thức thanh toán</label><select class="form-select" name="Phuong_Thuc"><option value="cod">Thanh toán khi nhận hàng</option><option value="bank">Chuyển khoản ngân hàng</option></select></div><div class="checkout-total">Tổng thanh toán <strong><?php echo dinh_dang_tien($tong); ?></strong></div><button class="btn btn-primary btn-lg w-100">Đặt hàng</button></form></div>
<?php require("cuoi_trang.php"); ?>