// da hình thông qua kế thừa													
	<?php													
	class Animal {													
	    public function sound() {													
	        echo "Some generic animal sound\n";													
	    }													
	}													
														
	class Dog extends Animal {													
	    public function sound() {													
	        echo "Gâu gâu \n <br>";													
	    }													
	}													
														
	class Cat extends Animal {													
	    public function sound() {													
	        echo "Meo meo \n";													
	    }													
	}													
														
	// Demo đa hình													
	$animals = [		//nếu không dùng mảng thì phải tạo từng đối tượng và gọi phương thức sound() riêng lẻ											
	    new Dog(), 													
	    new Cat()													
	];													
														
	foreach ($animals as $a) {													
	    $a->sound(); // Gọi cùng 1 phương thức, nhưng hành vi khác nhau													
	}													
	?>													
														
			// đa hình có nằm trong trừu tượng không? và ngược lại?

														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
														
					