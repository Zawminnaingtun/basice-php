<?php 
class Car {
    //property
    //method
    private $brand = "Toyota";
    function move(){
        echo "move";
    }
    function stop(){
        echo "stop";
    }
}

$car = new Car();
echo $car -> brand;
// $car -> move();
// $car -> stop();
?>