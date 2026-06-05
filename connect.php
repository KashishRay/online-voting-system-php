<?php
// Create connection
$con = mysqli_connect("localhost", "root","", "voting_system" );

// Check connection
if ($con) {
    echo "connection successfull";
}
else{
  
    die(mysqli_error($con));
}
  

?>

