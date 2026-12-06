<?php
require_once("kiem_tra.php"); require_once("../ketnoi.php");
$ten_trang="Lịch sử kho";
$ds=mysqli_query($conn,"SELECT l.*,d.Ten_DT FROM lich_su_kho l JOIN dien_thoai d ON l.Ma_DT=d.Ma_DT ORDER BY l.Ngay_Giao_Dich DESC LIMIT 200");
require("dau_trang.php");
?>
<div class="panel-card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Thời gian</th><th>Sản phẩm</th><th>Loại giao dịch</th><th>Số lượng</th><th>Ghi chú</th></tr></thead><tbody>
<?php while($r=mysqli_fetch_assoc($ds)){ ?><tr><td><?php echo date("d/m/Y H:i",strtotime($r["Ngay_Giao_Dich"])); ?></td><td><?php echo hien_thi($r["Ten_DT"]); ?></td><td><?php echo hien_thi($r["Loai_Giao_Dich"]); ?></td><td><?php echo (int)$r["So_Luong"]; ?></td><td><?php echo hien_thi($r["Ghi_Chu"]); ?></td></tr><?php } ?>
<?php if(mysqli_num_rows($ds)==0) echo '<tr><td colspan="5" class="text-center text-muted">Chưa có giao dịch kho.</td></tr>'; ?>
</tbody></table></div></div>
<?php require("cuoi_trang.php"); ?>