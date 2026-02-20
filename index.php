<?php

$insert = false;
// to show the error
$errorMsg = "";

if(isset($_POST['name'])){
    $sever = "localhost";
    $username = "root";
    $password = "";
    $bdname = "bd_trip";

    $con = mysqli_connect($sever, $username, $password);

if (!$con) {
    die("connection to this database failed due to:" . mysqli_connect_error());
}
// echo "Success connecting to the db";

// Enhacne the security of the input.....
$name = mysqli_real_escape_string($con, $_POST['name']);
$gender = mysqli_real_escape_string($con, $_POST['gender']);
$age = mysqli_real_escape_string($con, $_POST['age']);
$email = mysqli_real_escape_string($con, $_POST['email']);
$phone = mysqli_real_escape_string($con, $_POST['phone']);
$desc = mysqli_real_escape_string($con, $_POST['desc']);

//
if(empty($name) || empty($email) || empty($phone)){
    $errorMsg = "Name, Email and Phone are requred!";
}
elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $errorMsg = "Invalid email Format!";
}
elseif(!str_ends_with( $email, '@gmail.com')){
    $errorMsg = "Only Gmail address are allowed for this trip!";
}
else{
    $sql = "INSERT INTO `trip` (`name`, `age`, `gender`, `email`, `phone`, `other`, `dt`) 
                VALUES ('$name', '$age', '$gender', '$email', '$phone', '$desc', current_timestamp());";
    
    if($con->query($sql) == true){
        $insert = true;
    }
    else{
        $errorMsg = "Database Erro: " . $con->error;
    }
}

// $sql = "INSERT INTO `bd_trip`.`trip` (`name`, `age`, `gender`, `email`, `phone`, `other`, `dt`) VALUES ('$name', '$age', '$gender', '$email', '$phone', '$desc', current_timestamp());";

// echo $sql;

// if($con->query($sql) == true){
//     // echo "Successfully Inserted";
//     $insert = true;
// }
// else{
//     echo"ERROR: $sql <br> $con->error";
// }

$con->close();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Travel Form</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto|Sriracha&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <img class="bg" src="bg.jpg" alt="DIU Dhaka">
    <div class="container">
        <h3>Welcome to Daffodil International University, Bangladesh Trip form</h3>
        <p>Enter your details and submit this form to confirm your participation in the trip </p>

        <?php
        if($insert == true){
            echo "<p class='submitMsg' style: 'color: green'>Thanks for submitting your form. We are happy to see you joining us for the Bangladesh
                trip</p>";
        }
        if(!empty($errorMsg)){
            echo "<p style= 'color: red;'>$errorMsg</p>"
        }
        ?>

            <form action="index.php" method="post" onsubmit="return validateForm()">
                <input type="text" name="name" id="name" placeholder="Enter your name" required>
                <input type="text" name="age" id="age" placeholder="Enter your Age" required>
                <input type="text" name="gender" id="gender" placeholder="Enter your gender" required>
                <input type="email" name="email" id="email" placeholder="Enter your email" required>
                <input type="phone" name="phone" id="phone" placeholder="Enter your phone" required>
                <textarea name="desc" id="desc" cols="30" rows="10"
                    placeholder="Enter any other information here"></textarea>
                <button class="btn">Submit</button>
            </form>
    </div>

    <script src="index.js"></script>

</body>

</html>