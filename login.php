<?php
session_start();
include('connect.php');

$username = $_POST['username'];
$password = $_POST['password'];
$standard = $_POST['standard'];

// SQL insert
$sql = "SELECT * FROM user  WHERE username='$username' and password='$password' and standard='$standard' ";

$result=mysqli_query($con, $sql);
if(mysqli_num_rows($result)>0)
{
        $sql = "SELECT username,votes,id FROM user  WHERE standard='group'";
         $resultgroup=mysqli_query($con, $sql);
             if(mysqli_num_rows($result)>0)
             {
                 $groups=mysqli_fetch_all( $resultgroup,MYSQLI_ASSOC);
                 $_SESSION['groups']=$groups;
            }
            $data=mysqli_fetch_array($result);
            $_SESSION['id']=$data['id'];
            $_SESSION['status']=$data['status'];
            $_SESSION['data']=$data;
           
             echo '<script>window.location="dashboard.php";</script>';

                
}
else 
    {
    echo "Error: " . mysqli_error($con);
    }
?>
