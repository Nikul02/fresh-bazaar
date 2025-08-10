<?php

include("../connection.php");

if($con && isset($_POST['submit']))
{
    $id=$_REQUEST['id'];
    $catName=$_POST['catName'];
  
    $sql="update categories set catName='$catName' where catId='$id'";
    $result=mysqli_query($con,$sql);

    if($result)
    {
        echo "<script> alert('Category Update Success ✔✔✔') </script>";
        echo "<script> window.location.href='../admin-category-view.php' </script>";
    

    }
}

?>