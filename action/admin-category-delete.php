<?php
include("../connection.php");

if($con)
{
    $id=$_REQUEST['id'];

    $sql="delete from categories where catId='$id'";
    $result=mysqli_query($con,$sql);

    
    echo "<script> window.location.href='../admin-category-view.php' </script>";
    
}
?>