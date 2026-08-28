<?php

// include('ninjas.php');
//require('ninjas.php');

// include and require are used to include another PHP file into the current file
// This is useful when we want to reuse code from another file

// require includes the file
// If the required file cannot be found, PHP will produce a fatal error
require 'ninjas.php';

// include also includes another file.
// If the included file cannot be found, PHP produces a warning but the script can continue running
include 'ninjas.php';

echo 'end of php';

?>

<!DOCTYPE html> 
<html> 
<head> 
    <title>PHP Tutorials</title> 
</head> 
<body> 
 
    <!--
        We can also include PHP files inside HTML.

        The same file can be included multiple times.
    -->
    <?php include('content.php'); ?> 
    <?php include('content.php'); ?> 
    <?php include('content.php'); ?> 

</body> 
</html>