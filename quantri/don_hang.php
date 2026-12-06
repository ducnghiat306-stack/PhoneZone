<?php
require_once("kiem_tra.php"); require_once("../ketnoi.php"); require_once("../ham_chung.php");
$ten_trang="Quản lý đơn hàng";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $id=(int)$_POST["Ma_HD"]; $trang_thai=$_POST["Trang_Thai"]??"cho_xac_nhan";
    $hop_le=["cho_xac_nhan","dang_xu_ly","dang_giao","hoan_thanh","da_huy"];
    if(in_array($trang_thai,$hop_le)){
        mysqli_begin_transaction($conn);
        try {
            $stmt=mysqli_prepare($conn,"SELECT Trang_Thai FROM hoa_don WHERE Ma_HD=? FOR UPDATE");
            mysqli_stmt_bind_param($stmt,"i",$id); mysqli_stmt_execute($stmt);
            $don=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            if(!$don) throw new Exception("Không tìm thấy đơn hàng.");
            // Nếu hủy đơn lần đầu, hoàn lại số lượng vào kho.
            if($trang_thai==="da_huy" && $don["Trang_Thai"]!=="da_huy"){
                $stmt=mysqli_prepare($conn,"SELECT Ma_DT,So_Luong FROM ct_hoadon WHERE Ma_HD=?");
                mysqli_stmt_bind_param($stmt,"i",$id); mysqli_stmt_execute($stmt);
                $chi_tiet=mysqli_stmt_get_result($stmt);
                while($ct=mysqli_fetch_assoc($chi_tiet)){
                    $stmt2=mysqli_prepare($conn,"UPDATE dien_thoai SET So_Luong_Ton=So_Luong_Ton+? WHERE Ma_DT=?");
                    mysqli_stmt_bind_param($stmt2,"ii",$ct["So_Luong"],$ct["Ma_DT"]); mysqli_stmt_execute($stmt2);
                    $loai_gd="hoan_hang"; $ghi_chu="Hoàn kho do hủy đơn #".$id;
                    $stmt2=mysqli_prepare($conn,"INSERT INTO lich_su_kho(Ma_DT,Loai_Giao_Dich,So_Luong,Ghi_Chu) VALUES(?,?,?,?)");
                    mysqli_stmt_bind_param($stmt2,"isis",$ct["Ma_DT"],$loai_gd,$ct["So_Luong"],$ghi_chu); mysqli_stmt_execute($stmt2);
                }
            }
            $stmt=mysqli_prepare($conn,"UPDATE hoa_don SET Trang_Thai=? WHERE Ma_HD=?");
            mysqli_stmt_bind_param($stmt,"si",$trang_thai,$id); mysqli_stmt_execute($stmt);
            mysqli_commit($conn); thong_bao("Đã cập nhật trạng thái đơn hàng.");
        } catch(Throwable $e) {
            mysqli_rollback($conn); thong_bao("Không cập nhật được đơn hàng: ".$e->getMessage(),"danger");
        }
    }
    chuyen_trang("don_hang.php");
}
$ds=mysqli_query($conn,"SELECT h.*,t.Ho_Ten FROM hoa_don h JOIN thanhvien t ON h.Ma_TV=t.Ma_TV ORDER BY h.Ma_HD DESC");
require("dau_trang.php");
?>
<div class="panel-card"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Ngày đặt</th><th>Tổng tiền</th><th>Trạng thái</th><th>Cập nhật</th></tr></thead><tbody>
<?php while($r=mysqli_fetch_assoc($ds)){ ?><tr><td>#<?php echo $r["Ma_HD"]; ?></td><td><?php echo hien_thi($r["Ho_Ten_Nhan"]); ?><small class="d-block text-muted"><?php echo hien_thi($r["So_Dien_Thoai"]); ?></small></td><td><?php echo date("d/m/Y H:i",strtotime($r["Ngay_Dat"])); ?></td><td class="fw-bold text-primary"><?php echo dinh_dang_tien($r["Tong_Tien"]); ?></td><td><?php echo hien_thi($r["Trang_Thai"]); ?></td><td><form method="post" class="d-flex gap-1"><input type="hidden" name="Ma_HD" value="<?php echo $r["Ma_HD"]; ?>"><select class="form-select form-select-sm" name="Trang_Thai"><option value="cho_xac_nhan" <?php if($r["Trang_Thai"]==="cho_xac_nhan")echo"selected"; ?>>Chờ xác nhận</option><option value="dang_xu_ly" <?php if($r["Trang_Thai"]==="dang_xu_ly")echo"selected"; ?>>Đang xử lý</option><option value="dang_giao" <?php if($r["Trang_Thai"]==="dang_giao")echo"selected"; ?>>Đang giao</option><option value="hoan_thanh" <?php if($r["Trang_Thai"]==="hoan_thanh")echo"selected"; ?>>Hoàn thành</option><option value="da_huy" <?php if($r["Trang_Thai"]==="da_huy")echo"selected"; ?>>Đã hủy</option></select><button class="btn btn-sm btn-primary">Lưu</button></form></td></tr><?php } ?>
<?php if(mysqli_num_rows($ds)==0) echo '<tr><td colspan="6" class="text-center text-muted">Chưa có đơn hàng.</td></tr>'; ?>
</tbody></table></div></div>
<?php require("cuoi_trang.php"); ?>