<?php
require_once("kiem_tra.php"); require_once("../ketnoi.php");
$ten_trang="Danh sách khách hàng";
$ds=mysqli_query($conn,"SELECT k.*,t.Ten_Dang_Nhap FROM khach_hang k LEFT JOIN thanhvien t ON k.Ma_TV=t.Ma_TV ORDER BY k.Ma_KH DESC");
require("dau_trang.php");
?>
<div class="panel-card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Mã KH</th><th>Họ tên</th><th>Số điện thoại</th><th>Email</th><th>Địa chỉ</th><th>Tài khoản</th></tr></thead><tbody>
<?php while($r=mysqli_fetch_assoc($ds)){ ?><tr><td><?php echo $r["Ma_KH"]; ?></td><td><b><?php echo hien_thi($r["Ho_Ten"]); ?></b></td><td><?php echo hien_thi($r["So_Dien_Thoai"]); ?></td><td><?php echo hien_thi($r["Email"]); ?></td><td><?php echo hien_thi($r["Dia_Chi"]); ?></td><td><?php echo hien_thi($r["Ten_Dang_Nhap"]??""); ?></td></tr><?php } ?>
<?php if(mysqli_num_rows($ds)==0) echo '<tr><td colspan="6" class="text-center text-muted">Chưa có khách hàng.</td></tr>'; ?>
</tbody></table></div></div>
<?php require("cuoi_trang.php"); ?>