// xử lý tạo class, thuộc tính, contructor, pthuc thuong, phương thức showInfo() để hiển thị thông tin sinh viên
<?php
class student {
    public $name;
    public $age;
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }
    public function showInfo():void{
        echo "<div class='card p-3 shadow-sm'>";
        echo "<h5 class='text-primary'>Thông tin sinh viên</h5>";
        echo "<p><b>Tên: </b>{$this->name}</p>";
        echo "<p><b>Tuổi: </b>{$this->age}</p>";
        echo "</div>";
    }
}
?>