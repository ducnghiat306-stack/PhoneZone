<?php
require_once("kiem_tra.php"); require_once("../ketnoi.php"); require_once("../ham_chung.php");
$ten_trang="Quản lý loại điện thoại";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $ten=trim($_POST["Ten_Loai"]??"");
    if($ten!==""){ $stmt=mysqli_prepare($conn,"INSERT INTO loai_dt(Ten_Loai) VALUES(?)"); mysqli_stmt_bind_param($stmt,"s",$ten); if(mysqli_stmt_execute($stmt)) thong_bao("Đã thêm loại điện thoại."); else thong_bao("Không thêm được loại điện thoại.","danger");}
    chuyen_trang("loai_dien_thoai.php");
}
$ds=mysqli_query($conn,"SELECT l.*,COUNT(d.Ma_DT) AS So_San_Pham FROM loai_dt l LEFT JOIN dien_thoai d ON l.Ma_Loai=d.Ma_Loai GROUP BY l.Ma_Loai ORDER BY l.Ten_Loai");
require("dau_trang.php");
?>
<div class="row g-3"><div class="col-lg-4"><div class="form-panel"><h5>Thêm loại mới</h5><form method="post"><label class="form-label">Tên loại điện thoại</label><input class="form-control mb-3" name="Ten_Loai" required placeholder="Ví dụ: Điện thoại thông minh"><button class="btn btn-primary">Thêm loại</button></form></div></div>
<div class="col-lg-8"><div class="panel-card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Mã loại</th><th>Tên loại</th><th>Số sản phẩm</th></tr></thead><tbody><?php while($r=mysqli_fetch_assoc($ds)){ ?><tr><td><?php echo $r["Ma_Loai"]; ?></td><td><?php echo hien_thi($r["Ten_Loai"]); ?></td><td><?php echo $r["So_San_Pham"]; ?></td></tr><?php } ?></tbody></table></div></div></div></div>
<?php require("cuoi_trang.php"); ?>