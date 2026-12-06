<?php
require_once("../ham_chung.php");
$ten_trang = $ten_trang ?? "Quản trị";
$tep_hien_tai = basename($_SERVER["PHP_SELF"]);
?>
<!DOCTYPE html>
<html lang="vi"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo hien_thi($ten_trang); ?> | PhoneZone</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="../css/giao_dien.css" rel="stylesheet">
</head><body>
<header class="admin-topbar">
    <a class="admin-logo" href="trang_chu.php"><span class="logo-icon"><i class="bi bi-phone-fill"></i></span><span><b>PhoneZone</b><small>HỆ THỐNG QUẢN LÝ</small></span></a>
    <div class="admin-user"><span class="avatar"><?php echo hien_thi(mb_substr($_SESSION["ten_quan_tri"] ?? "AD",0,2)); ?></span><span>Xin chào, <b><?php echo hien_thi($_SESSION["ten_quan_tri"] ?? "Quản trị viên"); ?></b></span><a href="dang_xuat.php" class="btn btn-sm btn-outline-light ms-2"><i class="bi bi-box-arrow-right"></i> Đăng xuất</a></div>
</header>
<div class="admin-layout">
<aside class="admin-sidebar">
    <div class="sidebar-caption">MENU QUẢN LÝ</div>
    <a class="<?php echo $tep_hien_tai==='trang_chu.php'?'active':''; ?>" href="trang_chu.php"><i class="bi bi-grid-1x2"></i> Tổng quan</a>
    <div class="sidebar-caption">SẢN PHẨM</div>
    <a class="<?php echo in_array($tep_hien_tai,['san_pham.php','them_san_pham.php','sua_san_pham.php'])?'active':''; ?>" href="san_pham.php"><i class="bi bi-phone"></i> Quản lý điện thoại</a>
    <a class="<?php echo $tep_hien_tai==='hang_dien_thoai.php'?'active':''; ?>" href="hang_dien_thoai.php"><i class="bi bi-tags"></i> Hãng điện thoại</a>
    <a class="<?php echo $tep_hien_tai==='loai_dien_thoai.php'?'active':''; ?>" href="loai_dien_thoai.php"><i class="bi bi-collection"></i> Loại điện thoại</a>
    <div class="sidebar-caption">BÁN HÀNG</div>
    <a class="<?php echo $tep_hien_tai==='don_hang.php'?'active':''; ?>" href="don_hang.php"><i class="bi bi-receipt"></i> Đơn hàng</a>
    <a class="<?php echo $tep_hien_tai==='khach_hang.php'?'active':''; ?>" href="khach_hang.php"><i class="bi bi-people"></i> Khách hàng</a>
    <div class="sidebar-caption">KHO & BÁO CÁO</div>
    <a class="<?php echo $tep_hien_tai==='nhap_kho.php'?'active':''; ?>" href="nhap_kho.php"><i class="bi bi-box-arrow-in-down"></i> Nhập kho / Mã vạch</a>
    <a class="<?php echo $tep_hien_tai==='lich_su_kho.php'?'active':''; ?>" href="lich_su_kho.php"><i class="bi bi-clock-history"></i> Lịch sử kho</a>
    <a class="<?php echo $tep_hien_tai==='thong_ke.php'?'active':''; ?>" href="thong_ke.php"><i class="bi bi-bar-chart"></i> Thống kê doanh thu</a>
    <div class="sidebar-bottom"><a href="../khachhang/trang_chu.php" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Xem cửa hàng</a></div>
</aside>
<main class="admin-content">
    <div class="content-topline"><div><div class="breadcrumb-small">PhoneZone / Quản trị</div><h1><?php echo hien_thi($ten_trang); ?></h1></div><span class="date-chip"><i class="bi bi-calendar3"></i> <?php echo date("d/m/Y"); ?></span></div>
    <?php hien_thi_thong_bao(); ?>
