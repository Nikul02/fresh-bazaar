<?php

include("connection.php");
if(isset($con) && isset($_REQUEST['uid']))
{
    $uid=$_REQUEST['uid'];
    $sql_wishlist="select w.*,p.* from wishlists w,products p where w.proId = p.proId and userId='$uid'";
    $result_wishlist=mysqli_query($con,$sql_wishlist);
    echo mysqli_num_rows($result_wishlist);
}

?> 