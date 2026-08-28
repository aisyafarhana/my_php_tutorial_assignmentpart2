<?php

// variable scope

// Variable scope determines where a variable can be accessed in our code

// There are two types shown in this lesson:
// 1. Local variables
// 2. Global variables

// local vars

// A variable created inside a function is local to that function
// It cannot be accessed outside the function

function myFunc(){
    $price = 10;
    echo $price;
}

// myFunct();
// echo $price

// Function parameters are also local to the function

 function myFuncTwo($age){
 echo $age;
 }

 // myFuncTwo(25);
 // echo $age;

// global variables

// A variable created outside a function has global scope

$name = 'mario';

// The global keyword allows us to access a global variable from inside a function

// function sayHello(){
// global $name;
// $name = 'yoshi';
// echo "hello $name";
// }

// sayHello();
// echo $name;

// The & symbol allows a function to change the original variable that was passed to it

function sayBye(&$name){
    $name = 'wario';
    echo "bye $name"
}

sayBye($name);
echo $name;

?>

<!DOCTYPE html> 
<html> 
<head> 
    <title>PHP Tutorials</title> 
</head> 
<body> 
 
</body> 
</html>