<?php
require_once("kiem_tra.php"); require_once("../ketnoi.php"); require_once("../ham_chung.php");
$ten=trim($_POST["Ten_DT"]??""); $barcode=trim($_POST["Ma_Vach"]??"");
$hang=(int)($_POST["Ma_Hang_DT"]??0); $loai=(int)($_POST["Ma_Loai"]??0);
$dung_luong=trim($_POST["Dung_Luong"]??""); $gia=(float)($_POST["Don_Gia"]??0);
$ton=(int)($_POST["So_Luong_Ton"]??0); $mo_ta=trim($_POST["Mo_Ta"]??"");
if($ten==="" || $gia<0 || $ton<0){thong_bao("Vui lòng kiểm tra lại thông tin sản phẩm.","danger");chuyen_trang("them_san_pham.php");}
if(!isset($_FILES["Hinh"]) || $_FILES["Hinh"]["error"]!==UPLOAD_ERR_OK){thong_bao("Bạn cần chọn ảnh sản phẩm.","danger");chuyen_trang("them_san_pham.php");}
$duoi=strtolower(pathinfo($_FILES["Hinh"]["name"],PATHINFO_EXTENSION));
$mime=mime_content_type($_FILES["Hinh"]["tmp_name"]);
$loai_anh=["jpg"=>"image/jpeg","jpeg"=>"image/jpeg","png"=>"image/png","webp"=>"image/webp"];
if(!isset($loai_anh[$duoi]) || $loai_anh[$duoi]!==$mime || $_FILES["Hinh"]["size"]>5*1024*1024){thong_bao("Ảnh không hợp lệ hoặc lớn hơn 5MB.","danger");chuyen_trang("them_san_pham.php");}
$ten_anh=uniqid("dt_",true).".".$duoi;
if(!move_uploaded_file($_FILES["Hinh"]["tmp_name"],"../uploads/".$ten_anh)){thong_bao("Không lưu được ảnh vào thư mục uploads.","danger");chuyen_trang("them_san_pham.php");}
$stmt=mysqli_prepare($conn,"INSERT INTO dien_thoai(Ten_DT,Hinh,Dung_Luong,Don_Gia,Ma_Hang_DT,Ma_Loai,So_Luong_Ton,Ma_Vach,Mo_Ta,Trang_Thai) VALUES(?,?,?,?,?,?,?,?,?,'dang_ban')");
mysqli_stmt_bind_param($stmt,"sssdiiiss",$ten,$ten_anh,$dung_luong,$gia,$hang,$loai,$ton,$barcode,$mo_ta);
# Replace invalid whitespace in bind type signature below before writing
if(!mysqli_stmt_execute($stmt)){@unlink("../uploads/".$ten_anh);thong_bao("Không lưu được sản phẩm: ".mysqli_error($conn),"danger");chuyen_trang("them_san_pham.php");}
thong_bao("Đã thêm điện thoại mới."); chuyen_trang("san_pham.php");
?>