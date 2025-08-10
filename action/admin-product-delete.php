<?php
include('../connection.php');

if($con)
{
    $id=$_REQUEST['id'];
   
    $sql="delete from products where proId='$id'";
    $result=mysqli_query($con,$sql);
     
    echo "<script> window.location.href='../admin-product-view.php' </script>";

}
?>