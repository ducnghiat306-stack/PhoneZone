<?php
require_once("kiem_tra.php");
require_once("../ketnoi.php");
$ten_trang = "Tổng quan cửa hàng";
$tong_sp = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS so FROM dien_thoai"))["so"];
$tong_kh = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS so FROM khach_hang"))["so"];
$tong_dh = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS so FROM hoa_don"))["so"];
$doanh_thu = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(Tong_Tien),0) AS tien FROM hoa_don WHERE Trang_Thai='hoan_thanh'"))["tien"];
$don_moi = mysqli_query($conn,"SELECT h.*, t.Ho_Ten FROM hoa_don h JOIN thanhvien t ON h.Ma_TV=t.Ma_TV ORDER BY h.Ma_HD DESC LIMIT 6");
$sp_sap_het = mysqli_query($conn,"SELECT Ten_DT,So_Luong_Ton FROM dien_thoai WHERE So_Luong_Ton<=5 ORDER BY So_Luong_Ton ASC LIMIT 5");
require("dau_trang.php");
?>
<div class="welcome-panel"><div><span class="welcome-label">BẢNG ĐIỀU KHIỂN</span><h2>Chào mừng trở lại, <?php echo hien_thi($_SESSION["ten_quan_tri"]); ?>!</h2><p>Theo dõi hoạt động cửa hàng PhoneZone tại một nơi.</p></div><a href="them_san_pham.php" class="btn btn-light"><i class="bi bi-plus-lg"></i> Thêm điện thoại</a></div>
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-icon blue"><i class="bi bi-phone"></i></div><div><span>Tổng điện thoại</span><strong><?php echo (int)$tong_sp; ?></strong></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-icon purple"><i class="bi bi-people"></i></div><div><span>Khách hàng</span><strong><?php echo (int)$tong_kh; ?></strong></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-icon orange"><i class="bi bi-receipt"></i></div><div><span>Đơn hàng</span><strong><?php echo (int)$tong_dh; ?></strong></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat-card"><div class="stat-icon green"><i class="bi bi-cash-stack"></i></div><div><span>Doanh thu hoàn thành</span><strong class="stat-money"><?php echo dinh_dang_tien($doanh_thu); ?></strong></div></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-8"><div class="panel-card"><div class="panel-heading"><h5>Đơn hàng mới nhất</h5><a href="don_hang.php">Xem tất cả</a></div>
    <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Ngày đặt</th><th>Tổng tiền</th><th>Trạng thái</th></tr></thead><tbody>
    <?php while($dh=mysqli_fetch_assoc($don_moi)) { ?><tr><td>#<?php echo $dh["Ma_HD"]; ?></td><td><?php echo hien_thi($dh["Ho_Ten"]); ?></td><td><?php echo date("d/m/Y",strtotime($dh["Ngay_Dat"])); ?></td><td><?php echo dinh_dang_tien($dh["Tong_Tien"]); ?></td><td><span class="badge-status"><?php echo hien_thi($dh["Trang_Thai"]); ?></span></td></tr><?php } ?>
    <?php if(mysqli_num_rows($don_moi)==0) echo '<tr><td colspan="5" class="text-center text-muted py-4">Chưa có đơn hàng.</td></tr>'; ?>
    </tbody></table></div></div></div>
    <div class="col-lg-4"><div class="panel-card"><div class="panel-heading"><h5>Sản phẩm sắp hết</h5><a href="san_pham.php">Quản lý</a></div>
    <?php while($sp=mysqli_fetch_assoc($sp_sap_het)) { ?><div class="low-stock-row"><span><?php echo hien_thi($sp["Ten_DT"]); ?></span><b><?php echo (int)$sp["So_Luong_Ton"]; ?> máy</b></div><?php } ?>
    </div></div>
</div>
<?php require("cuoi_trang.php"); ?>