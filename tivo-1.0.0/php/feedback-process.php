<?php
include('Connectionindb.php');
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phoneno=$_POST['phoneno'];
    $feedback=$_POST['feedback'];
   
    $statement=mysqli_prepare($con,"INSERT INTO `feedback` values(null,?, ?, ?,?)");
     mysqli_stmt_bind_param($statement, 'ssss', $name, $email, $phoneno, $feedback); 
     if(!mysqli_stmt_execute($statement))
     {
          die("Insertion Failed".mysqli_connect_error());
     }   
     else{
        //  echo "data insert suceessfully";
         header("Location:../index.php");

     }
    }
  
?> 