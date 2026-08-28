<?php

// conditional statements

// Conditional statements allow us to run
// different code depending on a condition

// if = checks the first condition
// elseif = checks another condition
// else = runs when none of the conditions are met
$price = 20;

if ($price < 10) {
    echo 'the condition is met';
} elseif ($price < 20) {
    echo 'elselif condition met';
} else {
    echo 'condition not met';
}

 $products = [
        ['name' => 'shiny star', 'price' => 20],
        ['name' => 'green shell', 'price' => 10],
        ['name' => 'red shell', 'price' => 15],
        ['name' => 'gold coin', 'price' => 5],
        ['name' => 'lightning bolt', 'price' => 40],
        ['name' => 'banana skin', 'price' => 2]
    ];

    // foreach allows us to check each product
    // inside the products array

    foreach($products as $product) {

    // if($product['price'] < 15 && $product['price'] > 2){
    //   echo $product['name'] . '<br />';
    // }

    // && means AND
    // Both conditions must be true

    // if($product['price'] > 20 || $product['price'] < 10){
    // echo $product['name'] . '<br />';
    // }
    }

    // || means OR
    // Only one of the conditions needs to be true

?>


<!DOCTYPE html>
<html>
<head>
    <title>PHP Tutorials</title>
</head>
<body>

    <div>
        <ul>
            <?php foreach($products as $product){ ?>
                <?php if($product['price'] > 15){ ?>
                    <li><?php echo $product['name']; ?></li>
                <?php } ?>
            <?php } ?>
        </ul>
    </div>  

</body>
</html>