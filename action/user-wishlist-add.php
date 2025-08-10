<?php
include("../connection.php");

if(isset($_REQUEST['wishlist']) && isset($_SESSION['userId']))
{
    
	$wishId=$_REQUEST['wishlist'];
	$userId=$_SESSION['userId'];

    $sql="insert into wishlists(proId,userId) values ('$wishId','$userId')"; 
    $result=mysqli_query($con,$sql);

    if($result)
    {
         echo "<script> alert('Item is wish listed'); window.location.href='../wishlist.php'</script>";
    }
}
else
{
    echo "<script> window.location.href='../login.php'</script>";
}
?>