<?php 
 
// continue & break 

// break = stops the loop completely
// continue = skips the current iteration and moves to the next item

// $price = 20; 
 
// if ($price < 10) { 
//     echo 'the condition is met'; 
// } elseif ($price < 20) { 
//     echo 'elselif condition met'; 
// } else { 
//     echo 'condition not met'; 
// } 
 
 $products = [ 
        ['name' => 'shiny star', 'price' => 20], 
        ['name' => 'green shell', 'price' => 10], 
        ['name' => 'red shell', 'price' => 15], 
        ['name' => 'gold coin', 'price' => 5], 
        ['name' => 'lightning bolt', 'price' => 40], 
        ['name' => 'banana skin', 'price' => 2] 
    ]; 
 
    foreach($products as $product) {
        // break stops the foreach loop completely when the product name is lightning bolt
        if($product['name'] === 'lightning bolt'){
            break;
        }
        
        // continue skips this product if its price is greater than 15
        if($product['price'] > 15){
            continue;
        }

        // Display the product name
        echo $product['name'] . '<br />';
    
    } 
 
?> 
 
 
<!DOCTYPE html> 
<html> 
<head> 
    <title>PHP Tutorials</title> 
</head> 
<body> 
 
</body> 
</html>  