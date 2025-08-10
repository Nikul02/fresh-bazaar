<?php
include("../connection.php");
if(isset($_REQUEST['pid']) && isset($_SESSION['userId']))
{
    $proId=$_REQUEST['pid'];
    $sql_wishlist_del="delete from wishlists where proId='$proId' and userId='$_SESSION[userId]'";
    $result_wishlist_del=mysqli_query($con,$sql_wishlist_del);
    if($result_wishlist_del)
    {
        echo "<script> alert('Item Remove from your wishlist');</script>";
        echo "<script> window.location.href='$_SERVER[HTTP_REFERER]'</script>";
    }
}
// echo 'rm';
?>