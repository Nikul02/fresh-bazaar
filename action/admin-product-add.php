   <?php
   
   include("../connection.php");
   if(isset($_POST["submit"]))
   {

      $proName=$_POST['proName'];
      $proPrice=$_POST['proPrice'];
      $proWeight=$_POST['proWeight'];
      $proDesc=$_POST['proDesc'];
      $proImage=$_FILES['proImage']['name'];
      $tmp=$_FILES['proImage']['tmp_name'];
      $catId=$_POST['catId'];

               $in="insert into products(proName,proImage,proPrice,proDesc,proWeight,catId) values('$proName','$proImage','$proPrice','$proDesc','$proWeight','$catId')";
               $result=mysqli_query($con,$in);
         
      if($result)
      {
         echo "<script> alert('Prodcut Inserted success ✔✔✔✔✔'); </script>";
         echo "<script> window.location.href='../admin-product-add.php' </script>";
         move_uploaded_file($tmp,"../upimg/".$proImage);
      }
      echo mysqli_error($con);

   }


   ?>
