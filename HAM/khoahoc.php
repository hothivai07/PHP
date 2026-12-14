<?php
$course = array(
    'FRONTEND' => array(
        'title' => 'khóa học lập trình Front-end online',
        'fee' => 1200000
    ),
    'PHP-MYSQL' => array(
        'title' => 'khóa học lập trình web PHP-MYSQL',
        'fee' => 1680000
    )
);
foreach($course as $k => $v){
    echo "{$k}<br/>";
    echo "--{$v['title']}<br/>";
       echo "--{$v['fee']}<br/>";
}
?>