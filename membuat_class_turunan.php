class Mammal extends Animal {
    public function hasFur() {
        return $this->name . " has fur.";
    }
}

class Bird extends Animal {
    public function fly() {
        return $this->name . " is flying.";
    }
}

class Fish extends Animal {
    public function swim() {
        return $this->name . " is swimming.";
    }
}