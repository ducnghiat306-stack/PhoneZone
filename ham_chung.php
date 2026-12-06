<?php
// Các hàm dùng chung trong toàn bộ website
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function chuyen_trang($duong_dan) {
    header("Location: " . $duong_dan);
    exit;
}

function hien_thi($gia_tri) {
    return htmlspecialchars((string)$gia_tri, ENT_QUOTES, "UTF-8");
}

function dinh_dang_tien($so_tien) {
    return number_format((float)$so_tien, 0, ",", ".") . " đ";
}

function thong_bao($noi_dung, $loai = "success") {
    $_SESSION["thong_bao"] = ["noi_dung" => $noi_dung, "loai" => $loai];
}

function hien_thi_thong_bao() {
    if (isset($_SESSION["thong_bao"])) {
        $tb = $_SESSION["thong_bao"];
        echo '<div class="alert alert-' . hien_thi($tb["loai"]) . ' alert-dismissible fade show" role="alert">';
        echo hien_thi($tb["noi_dung"]);
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
        unset($_SESSION["thong_bao"]);
    }
}
?>