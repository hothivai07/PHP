<?php
$arr = ["apple", "banana", "orange", "grape", "kiwi"];

$search = isset($_POST["search"]) ? trim($_POST["search"]) : "";

if ($search === "") {
    echo "Vui lòng nhập từ khóa.";
} elseif (in_array($search, $arr, true)) {
    echo "Kết quả tìm kiếm: " . htmlspecialchars($search, ENT_QUOTES, "UTF-8");
} else {
    echo "Không tìm thấy kết quả: " . htmlspecialchars($search, ENT_QUOTES, "UTF-8");
}

echo '<br><a href="timkiem.php">Tìm lại</a>';
?>