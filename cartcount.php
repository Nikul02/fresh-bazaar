<?php
include "connection.php";

if($con && isset($_REQUEST["uid"]))
{
    $uid = $_REQUEST["uid"];
    $cmd = "Select a.*,p.* from addtocarts a,products p where a.proId = p.proId and userId = '$uid' ";
    $result = mysqli_query($con,$cmd);
    echo mysqli_num_rows($result);
}


?>