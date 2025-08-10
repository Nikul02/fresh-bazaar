<?php
 
 include("../connection.php");
if(isset($_POST["submit"]))
{

    $name=$_POST['name'];
    $dob=$_POST['dob'];
    $gender=$_POST['gender'];
    $mobileNo=$_POST['mobileNo'];
    $address=$_POST['address'];
    $emailId=$_POST['emailId'];
    $password=$_POST['password'];
    
    // echo "<script> alert('Register success') </script>";
    // //header("location:../register.php");
        $in="insert into users(name,dob,gender,mobileNo,address,emailId,pass) values('$name','$dob','$gender','$mobileNo','$address','$emailId','$password')";
        $result=mysqli_query($con,$in);
   
     if($result)
     {  
           // header("location:../register.php");
            echo "<script> alert('Register success') </script>";
            echo "<script> window.location.href='../register.php' </script>";    
   }
    echo mysqli_error($con);

 }


?>
