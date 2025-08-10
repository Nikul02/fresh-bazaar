<?php

include('../connection.php');
if($con && isset($_POST['submit']))
{
    $id=$_REQUEST['id'];

    $proName=$_POST['proName'];
    $proPrice=$_POST['proPrice'];
    $proWeight=$_POST['proWeight'];
    $proDesc=$_POST['proDesc'];
    $catId=$_POST['catId'];

    if($_FILES['proImage']['name']!="")
    {
      $proImage=$_FILES['proImage']['name'];
      $tmp=$_FILES['proImage']['tmp_name'];
   
            $in="update  products set proName='$proName',proImage='$proImage',proPrice='$proPrice',proDesc='$proDesc',proWeight='$proWeight',catId='$catId' where proId='$id'";
            $result=mysqli_query($con,$in);
            move_uploaded_file($tmp,"../upimg/".$proImage);
            echo "<script> alert('Prodcut Updated success ✔✔✔✔✔'); </script>";
            echo "<script> window.location.href='../admin-product-view.php' </script>";
            // echo "True";
    }
    else
    {
        $in="update  products set proName='$proName',proPrice='$proPrice',proDesc='$proDesc',proWeight='$proWeight',catId='$catId' where proId='$id'";
        $result=mysqli_query($con,$in);
        
        echo "<script> alert('Prodcut Updated success ✔✔✔✔✔'); </script>";
        echo "<script> window.location.href='../admin-product-view.php' </script>";
        // echo "False";
    }
       
        // if($result)
        // {
        //    echo "<script> alert('Prodcut Updated success ✔✔✔✔✔'); </script>";
        //    echo "<script> window.location.href='../admin-product-view.php' </script>";
        //   // move_uploaded_file($tmp,"../upimg/".$proImage);
        // }
           
  echo mysqli_error($con);

}


?>
