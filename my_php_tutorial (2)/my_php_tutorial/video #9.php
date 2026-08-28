<?php

    //loops

    // Loops allow us to repeat a block of code
    // multiple times

    $ninjas = ['shaun', 'ryu', 'yoshi'];

    // for($i = 0; $i < count($ninjas); $i++){
    // echo $ninjas[$i] . '<br />';
    //}

    // FOR LOOP
    //
    // A for loop has:
    // 1. Starting value
    // 2. Condition
    // 3. Increment

    // foreach($ninjas as $ninja){
    //echo $ninja . '<br />'
    //}

    // FOREACH LOOP
    //
    // foreach is useful when looping through arrays
    // It takes each value from the array one by one

    $products = [
        ['name' => 'shiny star', 'price' => 20],
        ['name' => 'green shell', 'price' => 10],
        ['name' => 'red shell', 'price' => 15],
        ['name' => 'gold coin', 'price' => 5],
        ['name' => 'lightning bolt', 'price' => 40],
        ['name' => 'banana skin', 'price' => 2]
    ];

    // foreach($product as $product){
    // echo $product['name'] . ' - ' . $product['price'];
    // echo '<br />';
    // }

    $i = 0;

    while($i < count($products)){
        echo $product[$i]['name'];
        echo '<br />';
        $i++;
    }


?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Tutorials</title>
</head>
<body>

<h1>Products</h1>
<ul>
    <?php foreach($product as $product){ ?>

        <h3><?php echo $product['name']; ?></h3>
        <p> <?php echo $product['price']; ?></p>
    
    <?php } ?>
</ul>

</body>
</html>
