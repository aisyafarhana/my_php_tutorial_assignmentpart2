<?php

// Create empty variables to store the user's input
$title = $email = $ingredients = '';

// Create an array to store error messages
$errors = array('email'=>'', 'title'=>'', 'ingredients'=>'');

// Check if the form has been submitted
// $_POST is used to collect data sent from the form
if(isset($_POST['submit'])){

    // check email
    // Check if email field is empty
    if(empty($_POST['email'])){
        // Store the error message in the errors array
        $errors['email'] = 'An email is required';
    } else {
        // Store the email entered by the user
        $email = $_POST['email'];

        // filter_var() can be used to validate an email address
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errors['email'] = 'Email must be a valid email address';
        }
    }

    // check title
    if(empty($_POST['title'])){
        $errors['title'] = 'A title is required';
    } else {
        // Store the pizza title
        $title = $_POST['title'];

        // preg_match() is used to check if the title contains only letters and spaces
        if(!preg_match('/^[a-zA-Z\s]+$/', $title)){
            $errors['title'] = 'Title must be letters and spaces only';
        }
    }

    // check ingredients
    if(empty($_POST['ingredients'])){
        $errors['ingredients'] = 'At least one ingredient is required';
    } else {
        // Store the ingredients entered by the user
        $ingredients = $_POST['ingredients'];

        // Allow letters, spaces and commas
        // Example: Chicken, Cheese, Tomato
        if(!preg_match('/^[a-zA-Z\s,]+$/', $ingredients)){
            $errors['ingredients'] = 'Ingredients must be a comma separated list';
        }
    }

} // end of POST check

?>

<!DOCTYPE html>

<?php include('header.php'); ?>

<section class="container grey-text">

    <h4 class="center">Add a Pizza</h4>

    <form class="white" action="add.php" method="POST">

        <label>Your Email:</label>

        <input type="text" name="email" value="<?php echo htmlspecialchars($email) ?>">

        <div class="red-text">
            <?php echo $errors['email']; ?>
        </div>


        <label>Pizza Title:</label>

        <input type="text" name="title" value="<?php echo htmlspecialchars($title) ?>">

        <div class="red-text">
            <?php echo $errors['title']; ?>
        </div>


        <label>Ingredients (comma separated):</label>

        <input type="text" name="ingredients" value="<?php echo htmlspecialchars($ingredients) ?>">

        <div class="red-text">
            <?php echo $errors['ingredients']; ?>
        </div>


        <div class="center">

            <input type="submit" name="submit" value="submit" class="btn brand z-depth-0">

        </div>

    </form>

</section>

<?php include('footer.php'); ?>

</html>