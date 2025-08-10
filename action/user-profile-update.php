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
        $sql="update users set name='$name',dob='$dob',gender='$gender',mobileNo='$mobileNo',address='$address',emailId='$emailId',pass='$password' where userId='".$_SESSION['userId']."'";
        $result=mysqli_query($con,$sql);
   
    if($result)
    {  
           // header("location:../register.php");
            echo "<script> alert('Profile Update Success ✅') </script>";
            echo "<script> window.location.href='../profile.php' </script>";    
    }
    echo mysqli_error($con);

 }


?>
