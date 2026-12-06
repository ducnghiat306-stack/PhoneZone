<?php
require_once("kiem_tra.php"); require_once("../ketnoi.php");
$ten_trang="Quản lý điện thoại";
$tu_khoa=trim($_GET["q"]??"");
$sql="SELECT d.*,h.Ten_Hang_DT,l.Ten_Loai FROM dien_thoai d LEFT JOIN hang_dt h ON d.Ma_Hang_DT=h.Ma_Hang_DT LEFT JOIN loai_dt l ON d.Ma_Loai=l.Ma_Loai";
if($tu_khoa!==""){
    $like="%".$tu_khoa."%";
    $stmt=mysqli_prepare($conn,$sql." WHERE d.Ten_DT LIKE ? OR d.Ma_Vach LIKE ? ORDER BY d.Ma_DT DESC");
    mysqli_stmt_bind_param($stmt,"ss",$like,$like); mysqli_stmt_execute($stmt); $ds=mysqli_stmt_get_result($stmt);
}else{$ds=mysqli_query($conn,$sql." ORDER BY d.Ma_DT DESC");}
require("dau_trang.php");
?>
<div class="toolbar"><form class="search-form" method="get"><input class="form-control" name="q" value="<?php echo hien_thi($tu_khoa); ?>" placeholder="Tìm theo tên hoặc mã vạch..."><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Tìm</button></form><a class="btn btn-primary" href="them_san_pham.php"><i class="bi bi-plus-lg"></i> Thêm điện thoại</a></div>
<div class="panel-card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Hình ảnh</th><th>Tên điện thoại</th><th>Hãng</th><th>Giá bán</th><th>Tồn kho</th><th>Mã vạch</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
<?php while($sp=mysqli_fetch_assoc($ds)) { ?>
<tr><td><?php if($sp["Hinh"] && file_exists("../uploads/".$sp["Hinh"])) { ?><img class="product-thumb" src="../uploads/<?php echo hien_thi($sp["Hinh"]); ?>"><?php } else { ?><div class="no-thumb"><i class="bi bi-phone"></i></div><?php } ?></td>
<td><b><?php echo hien_thi($sp["Ten_DT"]); ?></b><small class="d-block text-muted"><?php echo hien_thi($sp["Dung_Luong"]); ?></small></td>
<td><?php echo hien_thi($sp["Ten_Hang_DT"]??"Chưa phân loại"); ?></td><td class="text-primary fw-bold"><?php echo dinh_dang_tien($sp["Don_Gia"]); ?></td><td><?php echo (int)$sp["So_Luong_Ton"]; ?></td><td><?php echo hien_thi($sp["Ma_Vach"]); ?></td><td><span class="badge text-bg-<?php echo $sp["Trang_Thai"]==="dang_ban"?"success":"secondary"; ?>"><?php echo $sp["Trang_Thai"]==="dang_ban"?"Đang bán":"Tạm ngừng"; ?></span></td>
<td class="text-nowrap"><a class="btn btn-sm btn-light" href="sua_san_pham.php?id=<?php echo $sp["Ma_DT"]; ?>"><i class="bi bi-pencil"></i></a> <a class="btn btn-sm btn-outline-danger" href="xoa_san_pham.php?id=<?php echo $sp["Ma_DT"]; ?>" onclick="return confirm('Bạn có chắc muốn xóa điện thoại này?')"><i class="bi bi-trash"></i></a></td></tr>
<?php } ?>
<?php if(mysqli_num_rows($ds)==0) echo '<tr><td colspan="8" class="text-center text-muted py-4">Chưa có điện thoại nào.</td></tr>'; ?>
</tbody></table></div></div>
<?php require("cuoi_trang.php"); ?>