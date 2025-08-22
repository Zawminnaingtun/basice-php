<?php
$array = [1,2,3,4,5,6,7,8,9,10];
$array2 = ["a", "b", "c", "d", "e"];
$abc = array_merge($array, $array2);

print_r($abc);

// $result = array_map(function($value){
//     return $value * 2;
// }, $array);

// print_r($result);

$even = array_filter($array, function($value){
    return $value % 2 == 0;
});

print_r($even);
