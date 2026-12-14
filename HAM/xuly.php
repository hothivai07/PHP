
<?php

if (isset($_POST['ok'])) {

    $hk1 = $_POST['hk1'];
    $hk2 = $_POST['hk2'];

    $dtb = ($hk1 + $hk2) / 2;

    echo "<div class='ketqua'>";

    echo "<h3>Nhận xét: ";

    switch (true) {

        case ($dtb > 9):
            echo "Xuất sắc";
            break;

        case ($dtb > 8):
            echo "Giỏi";
            break;

        case ($dtb > 6.5):
            echo "Khá";
            break;

        case ($dtb > 5):
            echo "Trung bình";
            break;

        default:
            echo "Yếu";
            break;
    }

    echo "</h3>";

    echo "</div>";
}

?>
