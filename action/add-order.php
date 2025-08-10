<?php
include("../connection.php");

// echo $a;
$userId=$_SESSION['userId'];
if($con && isset($userId) && $_REQUEST['grandtotal']>0)
{
    $flag=0;
    $address=$_POST['address'];
    date_default_timezone_set("Asia/Kolkata");
    $today = date("Y\-m\-d");
    $grandtotal = $_REQUEST['grandtotal'];

    $sql_odr="insert into orders (userId,odrAddress,odrDate,grandTotal) values ('$userId','$address','$today','$grandtotal')";
    $result_odr=mysqli_query($con,$sql_odr);
    $odrId=mysqli_insert_id($con);

    if($result_odr)
    {
       // echo "<script> alert('Item inserted into the orders Table')</script>";
        
       $a="select a.*,p.* from addtocarts a,products p where a.proId=p.proId and userId='$userId'";
       $b=mysqli_query($con,$a);

       while($c=mysqli_fetch_array(($b)))
       {
        $proId=$c['proId'];
        $qty_addtocart=$c['qty'];
        $proPrice=$c['proPrice'];

            $sql_odr_item="insert into orderitems(odrId,proId,qty,price) values('$odrId','$proId','$qty_addtocart','$proPrice')";
            $result_odr_item=mysqli_query($con,$sql_odr_item);
            if($result_odr_item)
            {
              //  $falg = 1;
                //echo "<script>alert('Item stored into orderItems table') </script>";
                echo "<script> window.location.href='../checkout.php';</script>";

                $cart_del="delete from addtocarts where userId=$userId";
                $result_cart=mysqli_query($con,$cart_del);

                if($result_cart)
                {
                    $flag=1;
                }
            }

            if($falg=1)
            {
                $_SESSION['odrId'] = $odrId;
                
            }

       }
    }
}
else if($_REQUEST['grandtotal'] == 0)
{
    $gt=0;
    $_SESSION['zero']=$gt;

    echo "<script>window.location.href='../checkout.php'</script>";
    // echo "<script>swal('Your cart is empty','Keep shopping any one item','error');</script>";
}
else{
echo "Something Else !";

}
?>