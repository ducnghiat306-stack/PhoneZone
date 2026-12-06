<?php
require_once("../ketnoi.php"); require_once("../ham_chung.php");
if(!isset($_SESSION["ma_thanh_vien"])) chuyen_trang("dang_nhap.php");
$tv=(int)$_SESSION["ma_thanh_vien"]; $ho_ten=trim($_POST["Ho_Ten_Nhan"]??"");$sdt=trim($_POST["So_Dien_Thoai"]??"");$dia_chi=trim($_POST["Dia_Chi"]??"");$phuong_thuc=$_POST["Phuong_Thuc"]??"cod";
if($ho_ten===""||$sdt===""||$dia_chi===""){thong_bao("Vui lòng nhập đầy đủ thông tin nhận hàng.","danger");chuyen_trang("thanh_toan.php");}
mysqli_begin_transaction($conn);
try{
    $stmt=mysqli_prepare($conn,"SELECT g.Ma_DT,g.So_Luong,d.Don_Gia,d.So_Luong_Ton FROM gio_hang g JOIN dien_thoai d ON g.Ma_DT=d.Ma_DT WHERE g.Ma_TV=? FOR UPDATE");
    mysqli_stmt_bind_param($stmt,"i",$tv);mysqli_stmt_execute($stmt);$ds=mysqli_stmt_get_result($stmt);$items=[];$tong=0;
    while($r=mysqli_fetch_assoc($ds)){if($r["So_Luong"]>$r["So_Luong_Ton"])throw new Exception("Số lượng tồn kho không đủ.");$r["Thanh_Tien"]=$r["So_Luong"]*$r["Don_Gia"];$tong+=$r["Thanh_Tien"];$items[]=$r;}
    if(!$items)throw new Exception("Giỏ hàng trống.");
    $trang_thai="cho_xac_nhan";$ngay=date("Y-m-d H:i:s");
    $stmt=mysqli_prepare($conn,"INSERT INTO hoa_don(Ma_TV,Ho_Ten_Nhan,So_Dien_Thoai,Dia_Chi,Ngay_Dat,Tong_Tien,Phuong_Thuc,Trang_Thai) VALUES(?,?,?,?,?,?,?,?)");
    mysqli_stmt_bind_param($stmt,"issssdss",$tv,$ho_ten,$sdt,$dia_chi,$ngay,$tong,$phuong_thuc,$trang_thai);mysqli_stmt_execute($stmt);$ma_hd=mysqli_insert_id($conn);
    foreach($items as $it){$stmt=mysqli_prepare($conn,"INSERT INTO ct_hoadon(Ma_HD,Ma_DT,So_Luong,Don_Gia,Thanh_Tien) VALUES(?,?,?,?,?)");mysqli_stmt_bind_param($stmt,"iiidd",$ma_hd,$it["Ma_DT"],$it["So_Luong"],$it["Don_Gia"],$it["Thanh_Tien"]);mysqli_stmt_execute($stmt);
    $stmt=mysqli_prepare($conn,"UPDATE dien_thoai SET So_Luong_Ton=So_Luong_Ton-? WHERE Ma_DT=?");mysqli_stmt_bind_param($stmt,"ii",$it["So_Luong"],$it["Ma_DT"]);mysqli_stmt_execute($stmt);
    $loai="ban_hang";$ghi="Xuất kho theo đơn hàng #".$ma_hd;$stmt=mysqli_prepare($conn,"INSERT INTO lich_su_kho(Ma_DT,Loai_Giao_Dich,So_Luong,Ghi_Chu) VALUES(?,?,?,?)");mysqli_stmt_bind_param($stmt,"isis",$it["Ma_DT"],$loai,$it["So_Luong"],$ghi);mysqli_stmt_execute($stmt);}
    $stmt=mysqli_prepare($conn,"DELETE FROM gio_hang WHERE Ma_TV=?");mysqli_stmt_bind_param($stmt,"i",$tv);mysqli_stmt_execute($stmt);
    $stmt=mysqli_prepare($conn,"UPDATE khach_hang SET Ho_Ten=?,So_Dien_Thoai=?,Dia_Chi=? WHERE Ma_TV=?");mysqli_stmt_bind_param($stmt,"sssi",$ho_ten,$sdt,$dia_chi,$tv);mysqli_stmt_execute($stmt);
    mysqli_commit($conn);thong_bao("Đặt hàng thành công. Mã đơn hàng của bạn là #".$ma_hd);chuyen_trang("don_mua.php");
}catch(Throwable $e){mysqli_rollback($conn);thong_bao("Không thể đặt hàng: ".$e->getMessage(),"danger");chuyen_trang("gio_hang.php");}
?>