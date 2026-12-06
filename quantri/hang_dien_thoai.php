<?php
require_once("kiem_tra.php"); require_once("../ketnoi.php"); require_once("../ham_chung.php");
$ten_trang="Quản lý hãng điện thoại";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $ten=trim($_POST["Ten_Hang_DT"]??"");
    if($ten!==""){ $stmt=mysqli_prepare($conn,"INSERT INTO hang_dt(Ten_Hang_DT) VALUES(?)"); mysqli_stmt_bind_param($stmt,"s",$ten); if(mysqli_stmt_execute($stmt)) thong_bao("Đã thêm hãng điện thoại."); else thong_bao("Hãng đã tồn tại hoặc có lỗi.","danger");}
    chuyen_trang("hang_dien_thoai.php");
}
$ds=mysqli_query($conn,"SELECT h.*,COUNT(d.Ma_DT) AS So_San_Pham FROM hang_dt h LEFT JOIN dien_thoai d ON h.Ma_Hang_DT=d.Ma_Hang_DT GROUP BY h.Ma_Hang_DT ORDER BY h.Ten_Hang_DT");
require("dau_trang.php");
?>
<div class="row g-3"><div class="col-lg-4"><div class="form-panel"><h5>Thêm hãng mới</h5><form method="post"><label class="form-label">Tên hãng điện thoại</label><input class="form-control mb-3" name="Ten_Hang_DT" required placeholder="Ví dụ: Apple"><button class="btn btn-primary">Thêm hãng</button></form></div></div>
<div class="col-lg-8"><div class="panel-card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Mã hãng</th><th>Tên hãng</th><th>Số sản phẩm</th></tr></thead><tbody><?php while($r=mysqli_fetch_assoc($ds)){ ?><tr><td><?php echo $r["Ma_Hang_DT"]; ?></td><td><?php echo hien_thi($r["Ten_Hang_DT"]); ?></td><td><?php echo $r["So_San_Pham"]; ?></td></tr><?php } ?></tbody></table></div></div></div></div>
<?php require("cuoi_trang.php"); ?>