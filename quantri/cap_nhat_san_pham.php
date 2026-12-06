<?php
require_once("kiem_tra.php"); require_once("../ketnoi.php"); require_once("../ham_chung.php");
$id=(int)($_POST["Ma_DT"]??0); $ten=trim($_POST["Ten_DT"]??""); $barcode=trim($_POST["Ma_Vach"]??"");
$hang=(int)($_POST["Ma_Hang_DT"]??0); $loai=(int)($_POST["Ma_Loai"]??0);
$dung_luong=trim($_POST["Dung_Luong"]??""); $gia=(float)($_POST["Don_Gia"]??0); $ton=(int)($_POST["So_Luong_Ton"]??0);
$mo_ta=trim($_POST["Mo_Ta"]??""); $trang_thai=$_POST["Trang_Thai"]??"dang_ban";
if($id<=0 || $ten==="" || $gia<0 || $ton<0 || !in_array($trang_thai,["dang_ban","tam_ngung"])){thong_bao("Dữ liệu không hợp lệ.","danger");chuyen_trang("san_pham.php");}
$ten_anh=null;
if(isset($_FILES["Hinh"]) && $_FILES["Hinh"]["error"]===UPLOAD_ERR_OK){
    $duoi=strtolower(pathinfo($_FILES["Hinh"]["name"],PATHINFO_EXTENSION)); $mime=mime_content_type($_FILES["Hinh"]["tmp_name"]);
    $loai_anh=["jpg"=>"image/jpeg","jpeg"=>"image/jpeg","png"=>"image/png","webp"=>"image/webp"];
    if(!isset($loai_anh[$duoi]) || $loai_anh[$duoi]!==$mime || $_FILES["Hinh"]["size"]>5*1024*1024){thong_bao("Ảnh không hợp lệ hoặc lớn hơn 5MB.","danger");chuyen_trang("sua_san_pham.php?id=".$id);}
    $ten_anh=uniqid("dt_",true).".".$duoi;
    if(!move_uploaded_file($_FILES["Hinh"]["tmp_name"],"../uploads/".$ten_anh)){thong_bao("Không tải được ảnh lên.","danger");chuyen_trang("sua_san_pham.php?id=".$id);}
}
if($ten_anh){
    $stmt=mysqli_prepare($conn,"UPDATE dien_thoai SET Ten_DT=?,Hinh=?,Dung_Luong=?,Don_Gia=?,Ma_Hang_DT=NULLIF(?,0),Ma_Loai=NULLIF(?,0),So_Luong_Ton=?,Ma_Vach=NULLIF(?,''),Mo_Ta=?,Trang_Thai=? WHERE Ma_DT=?");
    mysqli_stmt_bind_param($stmt,"sssdiiisssi",$ten,$ten_anh,$dung_luong,$gia,$hang,$loai,$ton,$barcode,$mo_ta,$trang_thai,$id);
}else{
    $stmt=mysqli_prepare($conn,"UPDATE dien_thoai SET Ten_DT=?,Dung_Luong=?,Don_Gia=?,Ma_Hang_DT=NULLIF(?,0),Ma_Loai=NULLIF(?,0),So_Luong_Ton=?,Ma_Vach=NULLIF(?,''),Mo_Ta=?,Trang_Thai=? WHERE Ma_DT=?");
    mysqli_stmt_bind_param($stmt,"ssdiiisssi",$ten,$dung_luong,$gia,$hang,$loai,$ton,$barcode,$mo_ta,$trang_thai,$id);
}
if(mysqli_stmt_execute($stmt)){thong_bao("Đã cập nhật sản phẩm.");chuyen_trang("san_pham.php");}
thong_bao("Không cập nhật được sản phẩm: ".mysqli_error($conn),"danger");chuyen_trang("sua_san_pham.php?id=".$id);
?>