<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
//mảng 1 chiều
$colors = array("red", "green","blue");
foreach ($colors as $colors){
    echo "<span style='color: $colors;'>$colors</span><br>";
}
//mảng kết hợp
$colors = array("Red", "Green", "Blue");
foreach ($colors as $key => $value) {
    echo "<span style='color: $value;'>$value</span><br>";
}

?>

</body>
</html>