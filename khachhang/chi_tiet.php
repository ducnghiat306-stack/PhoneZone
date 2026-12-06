<?php
require_once("../ketnoi.php"); require_once("../ham_chung.php");
$id=(int)($_GET["id"]??0); $stmt=mysqli_prepare($conn,"SELECT d.*,h.Ten_Hang_DT,l.Ten_Loai FROM dien_thoai d LEFT JOIN hang_dt h ON d.Ma_Hang_DT=h.Ma_Hang_DT LEFT JOIN loai_dt l ON d.Ma_Loai=l.Ma_Loai WHERE d.Ma_DT=? AND d.Trang_Thai='dang_ban'");
mysqli_stmt_bind_param($stmt,"i",$id); mysqli_stmt_execute($stmt); $sp=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$sp){thong_bao("Không tìm thấy sản phẩm.","danger");chuyen_trang("trang_chu.php");}
$ten_trang=$sp["Ten_DT"]; require("dau_trang.php");
?>
<div class="detail-panel"><div class="detail-image"><?php if($sp["Hinh"]&&file_exists("../uploads/".$sp["Hinh"])){ ?><img src="../uploads/<?php echo hien_thi($sp["Hinh"]); ?>"><?php }else{ ?><img src="../images/dien-thoai-mac-dinh.svg" alt="Ảnh điện thoại mặc định"><?php } ?></div>
<div class="detail-info"><span class="hero-tag"><?php echo hien_thi($sp["Ten_Hang_DT"]??"PHONEZONE"); ?></span><h1><?php echo hien_thi($sp["Ten_DT"]); ?></h1><div class="detail-price"><?php echo dinh_dang_tien($sp["Don_Gia"]); ?></div><p><?php echo nl2br(hien_thi($sp["Mo_Ta"])); ?></p><ul><li>Dung lượng: <?php echo hien_thi($sp["Dung_Luong"]); ?></li><li>Loại: <?php echo hien_thi($sp["Ten_Loai"]??"Điện thoại"); ?></li><li>Tình trạng: <?php echo $sp["So_Luong_Ton"]>0?"Còn hàng":"Tạm hết hàng"; ?></li></ul>
<?php if($sp["So_Luong_Ton"]>0){ ?><a class="btn btn-primary btn-lg" href="them_gio_hang.php?id=<?php echo $id; ?>">Thêm vào giỏ hàng</a><?php }else{ ?><button class="btn btn-secondary" disabled>Hết hàng</button><?php } ?>
</div></div>
<?php require("cuoi_trang.php"); ?>