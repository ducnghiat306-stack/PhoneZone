<?php
require_once("kiem_tra.php"); require_once("../ketnoi.php");
$id=(int)($_GET["id"]??0);
$stmt=mysqli_prepare($conn,"SELECT * FROM dien_thoai WHERE Ma_DT=?"); mysqli_stmt_bind_param($stmt,"i",$id); mysqli_stmt_execute($stmt);
$sp=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if(!$sp){thong_bao("Không tìm thấy sản phẩm.","danger");chuyen_trang("san_pham.php");}
$ten_trang="Sửa thông tin điện thoại";
$hang=mysqli_query($conn,"SELECT * FROM hang_dt ORDER BY Ten_Hang_DT"); $loai=mysqli_query($conn,"SELECT * FROM loai_dt ORDER BY Ten_Loai");
require("dau_trang.php");
?>
<div class="form-panel"><form action="cap_nhat_san_pham.php" method="post" enctype="multipart/form-data"><input type="hidden" name="Ma_DT" value="<?php echo $id; ?>">
<div class="row g-3">
<div class="col-md-8"><label class="form-label">Tên điện thoại *</label><input class="form-control" name="Ten_DT" value="<?php echo hien_thi($sp["Ten_DT"]); ?>" required></div>
<div class="col-md-4"><label class="form-label">Mã vạch</label><input class="form-control" name="Ma_Vach" value="<?php echo hien_thi($sp["Ma_Vach"]); ?>"></div>
<div class="col-md-4"><label class="form-label">Hãng</label><select class="form-select" name="Ma_Hang_DT"><option value="">-- Chọn hãng --</option><?php while($h=mysqli_fetch_assoc($hang)){ ?><option value="<?php echo $h["Ma_Hang_DT"]; ?>" <?php if($h["Ma_Hang_DT"]==$sp["Ma_Hang_DT"]) echo "selected"; ?>><?php echo hien_thi($h["Ten_Hang_DT"]); ?></option><?php } ?></select></div>
<div class="col-md-4"><label class="form-label">Loại</label><select class="form-select" name="Ma_Loai"><option value="">-- Chọn loại --</option><?php while($l=mysqli_fetch_assoc($loai)){ ?><option value="<?php echo $l["Ma_Loai"]; ?>" <?php if($l["Ma_Loai"]==$sp["Ma_Loai"]) echo "selected"; ?>><?php echo hien_thi($l["Ten_Loai"]); ?></option><?php } ?></select></div>
<div class="col-md-4"><label class="form-label">Dung lượng</label><input class="form-control" name="Dung_Luong" value="<?php echo hien_thi($sp["Dung_Luong"]); ?>"></div>
<div class="col-md-4"><label class="form-label">Giá bán</label><input class="form-control" type="number" min="0" name="Don_Gia" value="<?php echo $sp["Don_Gia"]; ?>" required></div>
<div class="col-md-4"><label class="form-label">Số lượng tồn</label><input class="form-control" type="number" min="0" name="So_Luong_Ton" value="<?php echo $sp["So_Luong_Ton"]; ?>"></div>
<div class="col-md-4"><label class="form-label">Trạng thái</label><select class="form-select" name="Trang_Thai"><option value="dang_ban" <?php if($sp["Trang_Thai"]==="dang_ban") echo "selected"; ?>>Đang bán</option><option value="tam_ngung" <?php if($sp["Trang_Thai"]==="tam_ngung") echo "selected"; ?>>Tạm ngừng</option></select></div>
<div class="col-12"><label class="form-label">Mô tả</label><textarea class="form-control" name="Mo_Ta" rows="3"><?php echo hien_thi($sp["Mo_Ta"]); ?></textarea></div>
<div class="col-12"><label class="form-label d-block">Ảnh hiện tại</label><?php if($sp["Hinh"] && file_exists("../uploads/".$sp["Hinh"])) { ?><img src="../uploads/<?php echo hien_thi($sp["Hinh"]); ?>" class="edit-image"><?php } else { ?><span class="text-muted">Chưa có ảnh</span><?php } ?></div>
<div class="col-12"><label class="form-label">Chọn ảnh mới (không bắt buộc)</label><input class="form-control" type="file" name="Hinh" accept="image/jpeg,image/png,image/webp"></div>
<div class="col-12"><button class="btn btn-primary">Cập nhật</button> <a class="btn btn-light" href="san_pham.php">Quay lại</a></div>
</div></form></div>
<?php require("cuoi_trang.php"); ?>