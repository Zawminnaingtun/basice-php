<?php
function calculator ($num1, $num2, $operator){
    switch($operator){
        case "+":
            echo $num1 + $num2;
            break;
        case "-":
            echo $num1 - $num2;
            break;
        case "*":
            echo $num1 * $num2;
            break;
        case "/":
            echo $num1 / $num2;
            break;
        case "%":
            echo $num1 % $num2;
            break;
        default:
            echo "Invalid operator";
            break;
    }
}

calculator(10, 20, "+");