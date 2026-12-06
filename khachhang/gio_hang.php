<?php
require_once("../ketnoi.php"); require_once("../ham_chung.php");
if(!isset($_SESSION["ma_thanh_vien"])){thong_bao("Hãy đăng nhập để xem giỏ hàng.","warning");chuyen_trang("dang_nhap.php");}
$tv=(int)$_SESSION["ma_thanh_vien"];
if(isset($_GET["xoa"])){ $id=(int)$_GET["xoa"]; $stmt=mysqli_prepare($conn,"DELETE FROM gio_hang WHERE Ma_TV=? AND Ma_DT=?");mysqli_stmt_bind_param($stmt,"ii",$tv,$id);mysqli_stmt_execute($stmt);thong_bao("Đã xóa sản phẩm khỏi giỏ.");chuyen_trang("gio_hang.php");}
if($_SERVER["REQUEST_METHOD"]==="POST" && isset($_POST["cap_nhat"])){foreach($_POST["so_luong"] as $id=>$qty){$id=(int)$id;$qty=max(1,(int)$qty);$stmt=mysqli_prepare($conn,"UPDATE gio_hang SET So_Luong=? WHERE Ma_TV=? AND Ma_DT=?");mysqli_stmt_bind_param($stmt,"iii",$qty,$tv,$id);mysqli_stmt_execute($stmt);}thong_bao("Đã cập nhật giỏ hàng.");chuyen_trang("gio_hang.php");}
$stmt=mysqli_prepare($conn,"SELECT g.So_Luong,d.* FROM gio_hang g JOIN dien_thoai d ON g.Ma_DT=d.Ma_DT WHERE g.Ma_TV=?");mysqli_stmt_bind_param($stmt,"i",$tv);mysqli_stmt_execute($stmt);$ds=mysqli_stmt_get_result($stmt);$tong=0;
$ten_trang="Giỏ hàng";require("dau_trang.php");
?>
<div class="panel-card"><form method="post"><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th><th></th></tr></thead><tbody>
<?php while($sp=mysqli_fetch_assoc($ds)){ $tt=$sp["So_Luong"]*$sp["Don_Gia"]; $tong+=$tt; ?><tr><td><b><?php echo hien_thi($sp["Ten_DT"]); ?></b></td><td><?php echo dinh_dang_tien($sp["Don_Gia"]); ?></td><td><input type="number" min="1" max="<?php echo $sp["So_Luong_Ton"]; ?>" class="form-control" style="width:90px" name="so_luong[<?php echo $sp["Ma_DT"]; ?>]" value="<?php echo $sp["So_Luong"]; ?>"></td><td class="fw-bold"><?php echo dinh_dang_tien($tt); ?></td><td><a class="btn btn-sm btn-outline-danger" href="gio_hang.php?xoa=<?php echo $sp["Ma_DT"]; ?>">Xóa</a></td></tr><?php } ?>
</tbody></table></div><div class="cart-total"><button class="btn btn-outline-primary" name="cap_nhat">Cập nhật giỏ</button><strong>Tổng cộng: <?php echo dinh_dang_tien($tong); ?></strong><a class="btn btn-primary" href="thanh_toan.php">Tiến hành đặt hàng</a></div></form></div>
<?php require("cuoi_trang.php"); ?>