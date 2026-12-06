<?php
require_once("../ham_chung.php");
if (!isset($_SESSION["ma_quan_tri"])) {
    chuyen_trang("dang_nhap.php");
}
?>