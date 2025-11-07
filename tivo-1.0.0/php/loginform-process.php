<?php
session_start();
include('connectionindb.php');

if(isset($_POST['Submit'])){
    
    $email=$_POST['email'];
    $password=$_POST['password'];
    $query ="SELECT * FROM user WHERE email='$email' AND password='$password'";
    $result=mysqli_query($con,$query);
        while($row = mysqli_fetch_assoc($result)) {
            $uemail = $row['email'];
            $upassword = $row['password'];
            $isactive = $row['active'];
            $uid = $row['id'];
        }
        if ($email == $uemail && $password == $upassword) {
            if($isactive == 0){
                $_SESSION['uid'] = $uid;
                echo '<script>window.location.href="../index.php";</script>';
                // header("Location:../index.php");
            }else{
                header("Location:../AdminLTE-master/Dashboard.php");
            }
        } else {
            $message = "Login Not Successfully Done , Please Try Again!";
            echo "<script type='text/javascript'>alert('$message');</script>";
            header("Location:../log-in.html");
            
        }
}   
   
mysqli_close($con);
?>