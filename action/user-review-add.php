<?php

include("../connection.php");

if(isset($_SESSION['userId']) && isset($_REQUEST['reviewId']))
{
    $review=$_POST['review'];
    $proId=$_REQUEST['reviewId'];
    $today=date("Y\-m\-d");
    $userId=$_SESSION['userId'];
    

    $sql_rev="insert into reviews(proId,comment,reviewDate,userId) values('$proId','$review','$today','$userId')";
    $result_rev=mysqli_query($con,$sql_rev);

    if($result_rev)
    {
        // echo "<script> alert('Review Inserted');</script>";
        echo "<script>window.location.href = '$_SERVER[HTTP_REFERER]'</script>";
    }
}
else
{
    echo "<script> alert('Please Login First ! After Login You send review ');</script>";
    echo "<script>window.location.href = '$_SERVER[HTTP_REFERER]'</script>";
}
?>