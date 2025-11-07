<?php
include('Connectionindb.php');
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phoneno=$_POST['phoneno'];
    $grampanchayatname=$_POST['grampanchayatname'];
    $complaint=$_POST['complaint'];
    $imgname=$_FILES['image']['name'];
    $tmp_name=$_FILES['image']['tmp_name'];
    $size=$_FILES['image']['size'];
    $destination="C:/xampp/htdocs/E-Grampanchayatservice/tivo-1.0.0/uploads./".$imgname;
    $allow_type=['jpg','png','jpeg'];
if ($allow_type) {
    	move_uploaded_file($tmp_name, $destination);
    //$filename = $_FILES['file']['name'];

}
    $statement=mysqli_prepare($con,"INSERT INTO electricity_complaint values(null,?, ?, ?,?,?,?)");
     mysqli_stmt_bind_param($statement, 'ssssss', $name, $email, $phoneno, $grampanchayatname,$complaint,$imgname); 
     if(!mysqli_stmt_execute($statement))
     {
     
          die("Insertion Failed".mysqli_connect_error());
     }   
     else{
        // echo "data insert suceessfully";
        header("Location:../index.php");
        // header('php\loginform-process.php');
       // header('Location:../log-in.html');

     }
    }
  mysqli_close($con);
?> 