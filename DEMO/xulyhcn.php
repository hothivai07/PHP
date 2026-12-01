<?php
$chieuDai = "";
$chieuRong = "";
$dienTich = "";

if (isset($_POST['tinh'])) {
    $chieuDai = $_POST['chieu_dai'];
    $chieuRong = $_POST['chieu_rong'];
    $dienTich = $chieuDai * $chieuRong;
    
      switch (true) {
        case ($dienTich >= 90):
            $xepLoai = "Xuất sắc";
            break;
        case ($dienTich >= 80):
            $xepLoai = "Giỏi";
            break;
        case ($dienTich >= 70):
            $xepLoai = "Khá";
            break;
        case ($dienTich >= 60):
            $xepLoai = "Trung bình";
            break;
        default:
            $xepLoai = "Yếu";
            break;
    }   
}
?>
