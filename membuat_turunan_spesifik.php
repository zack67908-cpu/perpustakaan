class Dog extends Mammal {
    public function makeSound() {
        return "Woof! Woof!";
    }

    public function eat() {
        $parentEat = parent::eat();
        return $parentEat . " It eats very fast!";
    }
}

class Cat extends Mammal {
    public function makeSound() {
        return "Meow!";
    }
}

class Eagle extends Bird {
    public function makeSound() {
        return "Screech!";
    }
}

class Shark extends Fish {
    public function makeSound() {
        return "Silent predator.";
    }
}