<?php
require_once("../ketnoi.php"); require_once("../ham_chung.php");
if(!isset($_SESSION["ma_thanh_vien"])) chuyen_trang("dang_nhap.php");
$ma_hd=(int)($_GET["id"]??0); $tv=(int)$_SESSION["ma_thanh_vien"];
$stmt=mysqli_prepare($conn,"SELECT * FROM hoa_don WHERE Ma_HD=? AND Ma_TV=?");
mysqli_stmt_bind_param($stmt,"ii",$ma_hd,$tv); mysqli_stmt_execute($stmt); $don=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$don){thong_bao("Không tìm thấy đơn hàng.","danger");chuyen_trang("don_mua.php");}
$stmt=mysqli_prepare($conn,"SELECT c.*,d.Ten_DT,d.Hinh FROM ct_hoadon c JOIN dien_thoai d ON c.Ma_DT=d.Ma_DT WHERE c.Ma_HD=?");
mysqli_stmt_bind_param($stmt,"i",$ma_hd);mysqli_stmt_execute($stmt);$ds=mysqli_stmt_get_result($stmt);
$ten_trang="Chi tiết đơn hàng";require("dau_trang.php");
?>
<div class="panel-card mb-3"><div class="panel-heading"><h5>Đơn hàng #<?php echo $ma_hd; ?></h5><span class="badge-status"><?php echo hien_thi($don["Trang_Thai"]); ?></span></div><div class="p-3 row g-3 small"><div class="col-md-4"><b>Người nhận:</b> <?php echo hien_thi($don["Ho_Ten_Nhan"]); ?></div><div class="col-md-4"><b>Điện thoại:</b> <?php echo hien_thi($don["So_Dien_Thoai"]); ?></div><div class="col-md-4"><b>Ngày đặt:</b> <?php echo date("d/m/Y H:i",strtotime($don["Ngay_Dat"])); ?></div><div class="col-12"><b>Địa chỉ:</b> <?php echo hien_thi($don["Dia_Chi"]); ?></div></div></div>
<div class="panel-card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Sản phẩm</th><th>Số lượng</th><th>Đơn giá</th><th>Thành tiền</th></tr></thead><tbody><?php while($r=mysqli_fetch_assoc($ds)){ ?><tr><td><?php echo hien_thi($r["Ten_DT"]); ?></td><td><?php echo $r["So_Luong"]; ?></td><td><?php echo dinh_dang_tien($r["Don_Gia"]); ?></td><td><?php echo dinh_dang_tien($r["Thanh_Tien"]); ?></td></tr><?php } ?></tbody></table></div><div class="p-3 text-end fw-bold">Tổng tiền: <span class="text-danger"><?php echo dinh_dang_tien($don["Tong_Tien"]); ?></span></div></div>
<?php require("cuoi_trang.php"); ?>