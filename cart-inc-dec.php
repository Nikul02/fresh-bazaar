<?php
include "connection.php";

if(isset($_REQUEST["qty"]) && isset($_REQUEST["uid"]) && isset($_REQUEST["opr"]))
{
    $uid = $_REQUEST["uid"];
    $opr = $_REQUEST["opr"];
    $qty = $_REQUEST["qty"];
    $proid = $_REQUEST["proid"];
    $cmd_check = "select * from addtocarts where proId = '$proid' and userId = '$uid'";
    $result_check = mysqli_query($con,$cmd_check);
    $numrow = mysqli_num_rows($result_check);
    $row = mysqli_fetch_array($result_check);
    if($numrow > 0)
    {
        $cmd = "update addtocarts set qty = '$qty' where proId = '$proid' and userId = '$uid'";
        $result = mysqli_query($con,$cmd);
        if($result)
        {
            echo $qty;
        }
    }
    else
    {
        $cmd_pro = "select * from products where proId = '$proid'";
        $result_pro = mysqli_query($con,$cmd_pro);
        $row_pro = mysqli_fetch_array($result_pro);

        $cmd_insert = "insert into addtocarts(proId,qty,userId) values('$row_pro[proId]','$row_pro[proWeight]','$uid')";
        $result_insert = mysqli_query($con,$cmd_insert);
        if($result_insert)
        {
            echo $row_pro["proWeight"];
        }
    }
    
}


?>