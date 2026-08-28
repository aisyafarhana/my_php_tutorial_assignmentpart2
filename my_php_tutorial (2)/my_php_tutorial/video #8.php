<?php

    /// multi-dimensional arrays

    $blogs = [
        ['title' => 'mario party', 'author' => 'mario', 'content' => 'lorem', 'likes' => 30],
        ['title' => 'mario kart cheats', 'author' => 'toad', 'content' => 'lorem', 'likes' => 25],
        ['title' => 'zelda hidden chests', 'author' => 'link', 'content' => 'lorem', 'likes' => 30],
    ];

    // Accessing an item inside a multi-dimensional array
    //print_r($blogs[1][1]);

    // We can access a value using its associative key
    //echo $blogs[2]['author'];

    // count() tells us how many blogs are in the array
    //echo count($blogs);

    $blogs[] = ['title' => 'castle party', 'author' => 'peach', 'content' => 'lorem', 'likes' => 100],

    //print_r($blogs);
    $popped = array_pop($blogs);
    print_r($popped);

?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Tutorials</title>
</head>
<body>

    

    <h1><?php echo 'hello, ninjas'; ?></h1>

</body>
</html>
