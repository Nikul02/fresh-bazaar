<?php

include("../connection.php");

$cartdel=$_REQUEST['cart-del'];

$sql="delete from addtocarts where cartId='$cartdel'";
$result=mysqli_query($con,$sql);

if($result)
{
    echo "<script> window.location.href='../cart.php'</script>";
}
else
{
    echo mysqli_error($con);
}

?>