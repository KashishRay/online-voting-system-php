<?php

include('connect.php');

$username = $_POST['username'];
$password = $_POST['password'];
$standard = $_POST['standard']; // Make sure this matches your form
$status = 0;
$votes = 0;

// SQL insert
$sql = "INSERT INTO user (username, password, standard, status, votes) 
        VALUES ('$username', '$password', '$standard', '$status', '$votes')";

if (mysqli_query($con, $sql)) {
    echo "Registration successful!";
} else {
    echo "Error: " . mysqli_error($con);
}
?>
