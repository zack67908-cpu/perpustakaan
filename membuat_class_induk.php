<?php
class Animal {
    protected $name;

    public function __construct($name) {
        $this->name = $name;
    }

    public function eat() {
        return $this->name . " is eating.";
    }

    public function makeSound() {
        return "Some generic animal sound.";
    }
}
?>