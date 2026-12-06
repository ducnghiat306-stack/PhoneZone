<?php
require_once("../ham_chung.php");
$ten_trang=$ten_trang??"PhoneZone";
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo hien_thi($ten_trang); ?> | PhoneZone</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="../css/giao_dien.css" rel="stylesheet"></head><body class="store-body">
<header class="store-topbar"><div class="store-top-inner"><a class="store-brand" href="trang_chu.php"><span class="logo-icon"><i class="bi bi-phone-fill"></i></span><span><b>PhoneZone</b><small>ĐIỆN THOẠI CHÍNH HÃNG</small></span></a>
<form class="store-search" action="trang_chu.php" method="get"><input name="q" class="form-control" placeholder="Tìm điện thoại bạn yêu thích..." value="<?php echo hien_thi($_GET["q"]??""); ?>"><button><i class="bi bi-search"></i></button></form>
<div class="store-links"><a href="gio_hang.php"><i class="bi bi-bag"></i> Giỏ hàng</a><?php if(isset($_SESSION["ma_thanh_vien"])){ ?><a href="don_mua.php"><i class="bi bi-receipt"></i> Đơn mua</a><a href="dang_xuat.php"><i class="bi bi-box-arrow-right"></i> Thoát</a><?php }else{ ?><a href="dang_nhap.php"><i class="bi bi-person"></i> Đăng nhập</a><?php } ?></div></div></header>
<nav class="store-nav"><div class="store-nav-inner"><a href="trang_chu.php"><i class="bi bi-house"></i> Trang chủ</a><a href="trang_chu.php?hang=Apple">Apple</a><a href="trang_chu.php?hang=Samsung">Samsung</a><a href="trang_chu.php?hang=Xiaomi">Xiaomi</a><a href="trang_chu.php?hang=OPPO">OPPO</a><a href="trang_chu.php?hang=Vivo">Vivo</a><a href="trang_chu.php?hang=Google">Google</a></div></nav>
<main class="store-main"><?php hien_thi_thong_bao(); ?>
