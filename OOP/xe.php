<?php
class Xe {
    public $mau;
    public $tocdo;
    function chay():void{
        echo"xe đang chạy ở tốc độ: ".$this->tocdo."km/h";
    }
}
$xe1 = new Xe();
$xe1->mau = "Đỏ";
$xe1->tocdo = "50";
$xe1->chay();
echo "<br>";
echo "xe có màu: ".$xe1->mau;
echo "<br>";
$xe2 = new Xe();
$xe2->mau = "Xanh";
$xe2->tocdo = "80";
echo "Xe 2 có màu: ".$xe2->mau ." và có tốc độ: " .$xe2->tocdo."km/h";
