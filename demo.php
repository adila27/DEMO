<?php
function greetUser($name){
    echo "Myself $name<br>";
    echo "hello";
    
}

greetUser("Adila K Ibrahim");

function MyAge($age){
    echo "I'm $age! <br>";
}

MyAge("18 years old");

function sum($a,$b){
    $summ = $a+$b;
    $difference = $a-$b;
    $product = $a*$b;
    echo "a+b is $summ <br>" ;
    echo "a-b is $difference <br>";
    echo "a*b is $product";
}

sum(4,5);

?>