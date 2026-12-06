<?php
// Kết nối tới cơ sở dữ liệu PhoneZone
$may_chu = "localhost";
$nguoi_dung = "root";
$mat_khau = "";
$ten_csdl = "phonezone";

$conn = mysqli_connect($may_chu, $nguoi_dung, $mat_khau, $ten_csdl);
if (!$conn) {
    die("Không thể kết nối cơ sở dữ liệu: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>