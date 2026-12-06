<?php
require_once("../ketnoi.php"); require_once("../ham_chung.php");
$ten_trang="Điện thoại chính hãng";
$tu_khoa=trim($_GET["q"]??""); $hang=trim($_GET["hang"]??"");
$sql="SELECT d.*,h.Ten_Hang_DT FROM dien_thoai d LEFT JOIN hang_dt h ON d.Ma_Hang_DT=h.Ma_Hang_DT WHERE d.Trang_Thai='dang_ban' AND d.So_Luong_Ton>=0";
if($tu_khoa!==""){ $sql.=" AND d.Ten_DT LIKE '%".mysqli_real_escape_string($conn,$tu_khoa)."%'"; }
if($hang!==""){ $sql.=" AND h.Ten_Hang_DT='".mysqli_real_escape_string($conn,$hang)."'"; }
$sql.=" ORDER BY d.Ma_DT DESC";
$ds=mysqli_query($conn,$sql);
require("dau_trang.php");
?>
<section class="phonezone-banner" aria-label="Video giới thiệu PhoneZone">
    <video class="phonezone-banner-video" autoplay muted loop playsinline preload="metadata" poster="../images/banner-phonezone.png">
        <source src="../images/banner-phonezone.mp4" type="video/mp4">
        Trình duyệt của bạn không hỗ trợ video.
    </video>
</section>
<div class="benefit-row"><div><i class="bi bi-patch-check"></i><b>Sản phẩm rõ nguồn gốc</b><small>Thông tin minh bạch</small></div><div><i class="bi bi-truck"></i><b>Giao hàng tiện lợi</b><small>Hỗ trợ giao tận nơi</small></div><div><i class="bi bi-headset"></i><b>Hỗ trợ tận tâm</b><small>Luôn sẵn sàng tư vấn</small></div><div><i class="bi bi-arrow-repeat"></i><b>Chính sách rõ ràng</b><small>Hỗ trợ sau mua hàng</small></div></div>
<section id="san-pham"><div class="store-section-title"><div><span class="hero-tag">BỘ SƯU TẬP</span><h2>Điện thoại nổi bật</h2></div><span class="text-muted small"><?php echo mysqli_num_rows($ds); ?> sản phẩm</span></div>
<div class="row g-3">
<?php while($sp=mysqli_fetch_assoc($ds)){ ?>
<div class="col-6 col-md-4 col-xl-3"><div class="store-product-card">
<a href="chi_tiet.php?id=<?php echo $sp["Ma_DT"]; ?>" class="store-product-image"><?php if($sp["Hinh"] && file_exists("../uploads/".$sp["Hinh"])){ ?><img src="../uploads/<?php echo hien_thi($sp["Hinh"]); ?>" alt="<?php echo hien_thi($sp["Ten_DT"]); ?>"><?php }else{ ?><img src="../images/dien-thoai-mac-dinh.svg" alt="Ảnh điện thoại mặc định"><?php } ?></a>
<div class="store-product-info"><small><?php echo hien_thi($sp["Ten_Hang_DT"]??"Điện thoại"); ?></small><h5><a href="chi_tiet.php?id=<?php echo $sp["Ma_DT"]; ?>"><?php echo hien_thi($sp["Ten_DT"]); ?></a></h5><p><?php echo hien_thi($sp["Dung_Luong"]); ?></p><strong><?php echo dinh_dang_tien($sp["Don_Gia"]); ?></strong><a class="btn btn-outline-primary w-100 mt-3" href="them_gio_hang.php?id=<?php echo $sp["Ma_DT"]; ?>">Thêm vào giỏ</a></div>
</div></div>
<?php } ?>
<?php if(mysqli_num_rows($ds)==0) echo '<div class="col-12"><div class="empty-box">Chưa có sản phẩm phù hợp. Hãy quay lại sau nhé!</div></div>'; ?>
</div></section>
<?php require("cuoi_trang.php"); ?>