<?php
require_once("kiem_tra.php"); require_once("../ketnoi.php");
$ten_trang="Thống kê doanh thu";
$tu_ngay=$_GET["tu_ngay"]??date("Y-m-01"); $den_ngay=$_GET["den_ngay"]??date("Y-m-d");
$stmt=mysqli_prepare($conn,"SELECT COUNT(*) AS so_don,COALESCE(SUM(Tong_Tien),0) AS doanh_thu FROM hoa_don WHERE Trang_Thai='hoan_thanh' AND DATE(Ngay_Dat) BETWEEN ? AND ?");
mysqli_stmt_bind_param($stmt,"ss",$tu_ngay,$den_ngay); mysqli_stmt_execute($stmt); $tong=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$stmt=mysqli_prepare($conn,"SELECT DATE(Ngay_Dat) AS ngay,SUM(Tong_Tien) AS doanh_thu,COUNT(*) AS so_don FROM hoa_don WHERE Trang_Thai='hoan_thanh' AND DATE(Ngay_Dat) BETWEEN ? AND ? GROUP BY DATE(Ngay_Dat) ORDER BY ngay DESC");
mysqli_stmt_bind_param($stmt,"ss",$tu_ngay,$den_ngay); mysqli_stmt_execute($stmt); $ds=mysqli_stmt_get_result($stmt);
require("dau_trang.php");
?>
<div class="form-panel mb-3"><form class="row g-2 align-items-end"><div class="col-md-4"><label class="form-label">Từ ngày</label><input type="date" class="form-control" name="tu_ngay" value="<?php echo hien_thi($tu_ngay); ?>"></div><div class="col-md-4"><label class="form-label">Đến ngày</label><input type="date" class="form-control" name="den_ngay" value="<?php echo hien_thi($den_ngay); ?>"></div><div class="col-md-4"><button class="btn btn-primary">Lọc báo cáo</button></div></form></div>
<div class="row g-3 mb-3"><div class="col-md-6"><div class="stat-card"><div class="stat-icon green"><i class="bi bi-cash-stack"></i></div><div><span>Doanh thu đã hoàn thành</span><strong class="stat-money"><?php echo dinh_dang_tien($tong["doanh_thu"]); ?></strong></div></div></div><div class="col-md-6"><div class="stat-card"><div class="stat-icon blue"><i class="bi bi-receipt"></i></div><div><span>Số đơn hoàn thành</span><strong><?php echo (int)$tong["so_don"]; ?></strong></div></div></div></div>
<div class="panel-card"><div class="panel-heading"><h5>Doanh thu theo ngày</h5></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Ngày</th><th>Số đơn</th><th>Doanh thu</th></tr></thead><tbody><?php while($r=mysqli_fetch_assoc($ds)){ ?><tr><td><?php echo date("d/m/Y",strtotime($r["ngay"])); ?></td><td><?php echo $r["so_don"]; ?></td><td class="fw-bold text-primary"><?php echo dinh_dang_tien($r["doanh_thu"]); ?></td></tr><?php } ?></tbody></table></div></div>
<?php require("cuoi_trang.php"); ?>