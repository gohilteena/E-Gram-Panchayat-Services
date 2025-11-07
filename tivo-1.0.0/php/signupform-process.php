<?php
include('connectionindb.php');

if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $mobileno=$_POST['mobileno'];
    $address=$_POST['address'];
   $isactive=$_POST['active'];
   
     $statement=mysqli_prepare($con,'INSERT INTO user VALUES(null,?, ?, ?,?,?,?)');
     mysqli_stmt_bind_param($statement, 'sssssi', $name, $email, $password, $mobileno,$address,$isactive); 
     if(!mysqli_stmt_execute($statement))
     {
     die("Insertion Failed".mysqli_connect_error());
     }   
     else{
        // header('php\loginform-process.php');
        header('Location:../log-in.html');

     }
     
    mysqli_close($con);
 }



