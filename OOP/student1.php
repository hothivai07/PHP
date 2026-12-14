<?php
class student {
   
    public string $id;
    public string $name;
    public int $age;
    public function __construct(string $id, string $name, int $age) {
        $this->id = $id;
        $this->name = $name;
        $this->age = $age;

    }
     function study():void{
        echo "Sinh viên có id: ".$this->id.", tên: ".$this->name." và tuổi: ".$this->age;
    }
   
}
$student = new student("sv01","Hồ Thị Vải","19");
$student->study();
echo "<br>";
$student ->id = "sv02";
$student->name = "Hồ Thị Tuyết";
$student->age = "19";
echo "Sinh viên có id: ".$student->id.", tên: ".$student->name." và tuổi: ".$student->age;
?>