<?php
class BankAccount { 
    private float $balance = 0; //biến thuộc tính balance được khai báo là private, có nghĩa là nó chỉ có thể được truy cập từ bên trong lớp BankAccount. Điều này giúp bảo vệ dữ liệu và đảm bảo rằng số dư tài khoản không thể bị thay đổi trực tiếp từ bên ngoài lớp, mà chỉ thông qua các phương thức được định nghĩa trong lớp.

    public function deposit(float $amount): void {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Amount invalid');
        }
        $this->balance += $amount; //or $this->balance = $this->balance + $amount;
    } // tại sao chỉ $this->balance mà không $this->amount, vì $this->balance là biến thuộc tính của lớp BankAccount, còn $amount là tham số được truyền vào phương thức deposit. Khi bạn muốn cập nhật số dư tài khoản, bạn cần cộng số tiền nạp ($amount) vào số dư hiện tại ($this->balance). Nếu bạn chỉ sử dụng $this->balance mà không cộng thêm $amount, số dư sẽ không thay đổi và sẽ luôn bằng 0.
    public function getBalance(): float {
        return $this->balance;
    }

}
$naptien = new BankAccount();
$naptien->deposit(500); // sao không truyền vào 500k mà phải truyền vào 500, vì phương thức deposit được định nghĩa để nhận một tham số kiểu float, và 500 là một giá trị số nguyên (integer) hợp lệ trong PHP. Khi bạn truyền vào 500, PHP sẽ tự động chuyển đổi nó thành kiểu float khi cần thiết. Nếu bạn muốn biểu thị số tiền là 500.0 (float), bạn cũng có thể làm như vậy, nhưng việc chỉ sử dụng 500 vẫn hợp lệ và sẽ hoạt động đúng.
$sodu=$naptien->getBalance();
echo $sodu;
//protected: chỉ có thể truy cập trong lớp và các lớp con
//có cách nào mà truy cập vào không phụ thuộc vào private, public, protected ngoài và trong class kế thừa không, có cách, bạn có thể sử dụng phương thức public để truy cập vào thuộc tính private hoặc protected của lớp. Ví dụ, bạn có thể tạo một phương thức public trong lớp BankAccount để trả về số dư tài khoản, như đã làm với phương thức getBalance(). Bằng cách này, bạn có thể truy cập số dư từ bên ngoài lớp mà không cần quan tâm đến phạm vi truy cập của thuộc tính balance.