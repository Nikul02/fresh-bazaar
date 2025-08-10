<?php

include("../connection.php");
if(isset($_POST["submit"]))
{

        $catName=$_POST['catName'];
    

       $in="insert into categories(catName) values('$catName')";
       $result=mysqli_query($con,$in);
        
     if($result)
     {
        echo "<script> alert('Category Inserted successfully ✔✔✔✔✔'); </script>";
        echo "<script> window.location.href='../admin-category-add.php' </script>";           
     }
     echo mysqli_error($con);
  
}



?>