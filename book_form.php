<?php

$connection = mysqli_connect('localhost','root','','book_d');

if(isset($_POST['send']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $location = $_POST['location'];
    $guest = $_POST['guest'];
    $arrivals = $_POST['arrivals'];
    $leaving = $_POST['leaving'];

    $request = "insert into book_for( name, email, phone,	address, location, guests, arrivals, leaving )values
    ('$name', '$email', '$phone', '$address', '$location' , '$guest' , '$arrivals', '$leaving' )";
    echo 'submitted sucessfully';

    mysqli_query($connection, $request);

    header('location:book.php');
    
}
else{
    echo 'something went wrong try again';
}
?>





