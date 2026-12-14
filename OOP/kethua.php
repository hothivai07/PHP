<?php
// Lớp cha
class Person {
    protected $name;
    protected $age;
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }
    public function showInfo() {
        echo "Họ tên: $this->name <br>";
        echo "Tuổi: $this->age <br>";
    }
}
// Lớp con kế thừa từ Person
class Student extends Person {
    private $studentId;
    public function __construct($name, $age, $studentId) {
        // Gọi lại contructor của lớp cha
        parent::__construct($name, $age);
        $this->studentId = $studentId;
    }
    // ghi đè (override) phương thức showInfo()
    public function showInfo() {
        parent::showInfo(); //gọi lại showInfo của lớp cha //nếu không gọi parent::showInfo() thì điều gì xảy ra? => sẽ không hiển thị thông tin của lớp cha, chỉ hiển thị thông tin của lớp con
        echo "Mã sinh viên: $this->studentId <br>";
    }
}
// demo
$student = new Student("Hồ Thị Vải", 20, "sv001");
$student->showInfo();
?>