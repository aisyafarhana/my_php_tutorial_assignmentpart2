<?php

// functions

// Functions are blocks of code that we can reuse whenever we need them

// We create a function using the "function" keyword

// Parameters are values that we can pass into a function

function sayHello($name = 'shaun', $time ='morning'){
    echo "good $time $name";
}


//sayHello('mario');
// We can pass values into the parameters
sayHello('yoshi', 'night' );

// A function can return a value instead of directly echoing it
function formatProduct($product){
    // echo "($product['name]} costs £{$product['price']} to buy <br />" );
    return "{$product['name']} costs £{$product['price']} to buy <br />";
}

// $formatted = formatProduct(['name' => 'gold star', 'price' => 20]);
// echo formatted;

?>

<!DOCTYPE html> 
<html> 
<head> 
    <title>PHP Tutorials</title> 
</head> 
<body> 
 
</body> 
</html>