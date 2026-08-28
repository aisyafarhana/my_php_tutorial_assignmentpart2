<?php

    // indexed arrays

    // Indexed arrays use numbers as their keys
    // The first item has an index of 0

    $peopleOne = ['shaun', 'crystal', 'ryu'];
    //echo $peopleOne[1];

    $peopleTwo = array('ken', 'chun-li');
    //echo $peopleTwo[1];

    $ages = [20, 30, 40, 50];
    //print_r($ages);

    // We can change a value using its index
    $ages[1] = 25;
    //print_r($ages);

    // We can add a new value to the end of an array
    $ages[] = 60;
    //print_r($ages);

    // array_push() also adds a value to the end of an array
    array_push($ages, 70);
    //print_r($ages);

    // count() tells us how many items are inside an array
    //echo count($ages);

    $peopleThree = array_merge($peopleOne, $peopleTwo);
    //print_r($peopleThree);

    // associative arrays (key & value pairs)

    $ninjasOne = ['shaun' => 'black', 'mario' => 'orange', 'luigi' => 'brown'];
    //echo $ninjasOne['mario'];
    //print_r($ninjasOne);

    $ninjasTwo = array('browser' => 'green', 'peach' => yellow);
    //print_r($ninjasTwo);

    $ninjasTwo['peach'] = 'pink';
    //print_r($ninjasTwo);

    //echo count($ninjasOne);

    $ninjasThree = array_merge($ninjasOne, $ninjasTwo);
    print_r($ninjasThree);


?>

<!DOCTYPE html>
<html>
<head>
    <title>my first PHP file</title>
</head>
<body>


</body>
</html>
