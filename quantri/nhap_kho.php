<?php
require_once("kiem_tra.php"); require_once("../ketnoi.php"); require_once("../ham_chung.php");
$ten_trang="Nhập kho bằng mã vạch";
$ds=mysqli_query($conn,"SELECT Ma_DT,Ten_DT,Ma_Vach,So_Luong_Ton FROM dien_thoai ORDER BY Ten_DT");
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $barcode=trim($_POST["Ma_Vach"]??""); $so_luong=(int)($_POST["So_Luong"]??0); $ghi_chu=trim($_POST["Ghi_Chu"]??"");
    if($barcode==="" || $so_luong<=0){thong_bao("Hãy nhập mã vạch và số lượng lớn hơn 0.","danger");chuyen_trang("nhap_kho.php");}
    $stmt=mysqli_prepare($conn,"SELECT Ma_DT FROM dien_thoai WHERE Ma_Vach=? LIMIT 1"); mysqli_stmt_bind_param($stmt,"s",$barcode); mysqli_stmt_execute($stmt);
    $sp=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if(!$sp){thong_bao("Không tìm thấy sản phẩm có mã vạch này.","danger");chuyen_trang("nhap_kho.php");}
    mysqli_begin_transaction($conn);
    try{
        $ma_qt=(int)$_SESSION["ma_quan_tri"]; $ma_dt=(int)$sp["Ma_DT"];
        $stmt=mysqli_prepare($conn,"INSERT INTO phieu_nhap(Nguoi_Nhap,Ghi_Chu) VALUES(?,?)"); mysqli_stmt_bind_param($stmt,"is",$ma_qt,$ghi_chu); mysqli_stmt_execute($stmt); $ma_pn=mysqli_insert_id($conn);
        $gia_nhap=(float)($_POST["Don_Gia_Nhap"]??0);
        $stmt=mysqli_prepare($conn,"INSERT INTO ct_phieu_nhap(Ma_PN,Ma_DT,So_Luong,Don_Gia_Nhap) VALUES(?,?,?,?)"); mysqli_stmt_bind_param($stmt,"iiid",$ma_pn,$ma_dt,$so_luong,$gia_nhap); mysqli_stmt_execute($stmt);
        $stmt=mysqli_prepare($conn,"UPDATE dien_thoai SET So_Luong_Ton=So_Luong_Ton+? WHERE Ma_DT=?"); mysqli_stmt_bind_param($stmt,"ii",$so_luong,$ma_dt); mysqli_stmt_execute($stmt);
        $loai_gd="nhap_kho"; $stmt=mysqli_prepare($conn,"INSERT INTO lich_su_kho(Ma_DT,Loai_Giao_Dich,So_Luong,Ghi_Chu) VALUES(?,?,?,?)"); mysqli_stmt_bind_param($stmt,"isis",$ma_dt,$loai_gd,$so_luong,$ghi_chu); mysqli_stmt_execute($stmt);
        mysqli_commit($conn); thong_bao("Nhập kho thành công. Tồn kho đã được cập nhật.");
    }catch(Throwable $e){mysqli_rollback($conn);thong_bao("Lỗi nhập kho: ".$e->getMessage(),"danger");}
    chuyen_trang("nhap_kho.php");
}
require("dau_trang.php");
?>
<div class="row g-3"><div class="col-lg-5"><div class="form-panel"><h5><i class="bi bi-upc-scan"></i> Quét mã vạch nhập kho</h5><p class="text-muted small">Đặt con trỏ vào ô mã vạch và dùng máy quét. Máy quét thường nhập mã như bàn phím.</p>
<form method="post"><div class="mb-3"><label class="form-label">Mã vạch sản phẩm</label><input class="form-control form-control-lg" name="Ma_Vach" autofocus required></div><div class="mb-3"><label class="form-label">Số lượng nhập</label><input class="form-control" type="number" min="1" name="So_Luong" value="1" required></div><div class="mb-3"><label class="form-label">Giá nhập mỗi sản phẩm</label><input class="form-control" type="number" min="0" name="Don_Gia_Nhap" value="0"></div><div class="mb-3"><label class="form-label">Ghi chú</label><textarea class="form-control" name="Ghi_Chu" rows="2"></textarea></div><button class="btn btn-primary w-100">Xác nhận nhập kho</button></form></div></div>
<div class="col-lg-7"><div class="panel-card"><div class="panel-heading"><h5>Danh sách mã vạch</h5></div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Sản phẩm</th><th>Mã vạch</th><th>Tồn kho</th></tr></thead><tbody><?php while($r=mysqli_fetch_assoc($ds)){ ?><tr><td><?php echo hien_thi($r["Ten_DT"]); ?></td><td><?php echo hien_thi($r["Ma_Vach"]); ?></td><td><?php echo $r["So_Luong_Ton"]; ?></td></tr><?php } ?></tbody></table></div></div></div></div>
<?php require("cuoi_trang.php"); ?>