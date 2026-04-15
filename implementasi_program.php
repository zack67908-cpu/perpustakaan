$dog = new Dog("Buddy");
$cat = new Cat("Kitty");
$eagle = new Eagle("Garuda");
$shark = new Shark("Jaws");

echo $dog->eat() . "<br>";
echo $dog->makeSound() . "<br><br>";

echo $cat->eat() . "<br>";
echo $cat->makeSound() . "<br><br>";

echo $eagle->fly() . "<br>";
echo $eagle->makeSound() . "<br><br>";

echo $shark->swim() . "<br>";
echo $shark->makeSound();