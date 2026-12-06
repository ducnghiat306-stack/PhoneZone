<?php
require_once("kiem_tra.php"); require_once("../ketnoi.php");
$ten_trang="Thêm điện thoại mới";
$hang=mysqli_query($conn,"SELECT * FROM hang_dt ORDER BY Ten_Hang_DT");
$loai=mysqli_query($conn,"SELECT * FROM loai_dt ORDER BY Ten_Loai");
require("dau_trang.php");
?>
<div class="form-panel"><form action="luu_san_pham.php" method="post" enctype="multipart/form-data">
<div class="row g-3">
<div class="col-md-8"><label class="form-label">Tên điện thoại *</label><input class="form-control" name="Ten_DT" required></div>
<div class="col-md-4"><label class="form-label">Mã vạch / Barcode</label><input class="form-control" name="Ma_Vach" id="ma_vach" placeholder="Quét hoặc nhập mã"></div>
<div class="col-md-4"><label class="form-label">Hãng điện thoại</label><select class="form-select" name="Ma_Hang_DT"><option value="">-- Chọn hãng --</option><?php while($h=mysqli_fetch_assoc($hang)){ ?><option value="<?php echo $h["Ma_Hang_DT"]; ?>"><?php echo hien_thi($h["Ten_Hang_DT"]); ?></option><?php } ?></select></div>
<div class="col-md-4"><label class="form-label">Loại điện thoại</label><select class="form-select" name="Ma_Loai"><option value="">-- Chọn loại --</option><?php while($l=mysqli_fetch_assoc($loai)){ ?><option value="<?php echo $l["Ma_Loai"]; ?>"><?php echo hien_thi($l["Ten_Loai"]); ?></option><?php } ?></select></div>
<div class="col-md-4"><label class="form-label">Dung lượng</label><input class="form-control" name="Dung_Luong" placeholder="128GB, 256GB..."></div>
<div class="col-md-6"><label class="form-label">Giá bán (VNĐ) *</label><input class="form-control" type="number" min="0" name="Don_Gia" required></div>
<div class="col-md-6"><label class="form-label">Số lượng tồn</label><input class="form-control" type="number" min="0" name="So_Luong_Ton" value="0"></div>
<div class="col-md-12"><label class="form-label">Mô tả sản phẩm</label><textarea class="form-control" name="Mo_Ta" rows="3"></textarea></div>
<div class="col-md-12"><label class="form-label">Ảnh sản phẩm - chọn từ thiết bị *</label><input class="form-control" type="file" name="Hinh" accept="image/jpeg,image/png,image/webp" required><small class="text-muted">JPG, PNG, WEBP; tối đa 5MB.</small></div>
<div class="col-12 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-save"></i> Lưu sản phẩm</button><a class="btn btn-light" href="san_pham.php">Hủy</a></div>
</div></form></div>
<?php require("cuoi_trang.php"); ?>