<?php
require_once("../ketnoi.php"); require_once("../ham_chung.php");
if(!isset($_SESSION["ma_thanh_vien"])) chuyen_trang("dang_nhap.php");
$tv=(int)$_SESSION["ma_thanh_vien"];$stmt=mysqli_prepare($conn,"SELECT * FROM hoa_don WHERE Ma_TV=? ORDER BY Ma_HD DESC");mysqli_stmt_bind_param($stmt,"i",$tv);mysqli_stmt_execute($stmt);$ds=mysqli_stmt_get_result($stmt);
$ten_trang="Đơn mua của tôi";require("dau_trang.php");
?>
<div class="panel-card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Mã đơn</th><th>Ngày đặt</th><th>Tổng tiền</th><th>Phương thức</th><th>Trạng thái</th><th></th></tr></thead><tbody><?php while($r=mysqli_fetch_assoc($ds)){ ?><tr><td>#<?php echo $r["Ma_HD"]; ?></td><td><?php echo date("d/m/Y H:i",strtotime($r["Ngay_Dat"])); ?></td><td class="fw-bold"><?php echo dinh_dang_tien($r["Tong_Tien"]); ?></td><td><?php echo $r["Phuong_Thuc"]==="cod"?"Thanh toán khi nhận hàng":"Chuyển khoản"; ?></td><td><?php echo hien_thi($r["Trang_Thai"]); ?></td><td><a class="btn btn-sm btn-outline-primary" href="chi_tiet_don.php?id=<?php echo $r["Ma_HD"]; ?>">Chi tiết</a></td></tr><?php } ?><?php if(mysqli_num_rows($ds)==0) echo '<tr><td colspan="6" class="text-center text-muted py-4">Bạn chưa có đơn hàng nào.</td></tr>'; ?></tbody></table></div></div>
<?php require("cuoi_trang.php"); ?>