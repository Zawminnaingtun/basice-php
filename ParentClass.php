<?php

class ParentClass {
    public $name = "zaw zaw";
    public function sayHello(){
        echo "Hello";
    }
}

class ChildClass extends ParentClass {
    // public function sayHello(){
    //     echo "Hi";
    // }
}

$child = new ChildClass();
$child -> sayHello();
