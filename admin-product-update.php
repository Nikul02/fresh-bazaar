<?php include("connection.php"); ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>FRESH BAZAAR</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Lora:400,400i,700,700i&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Amatic+SC:400,700&display=swap" rel="stylesheet">

    <!-- <script src="js/jquery.min.js"></script> -->
    <link rel="stylesheet" href="css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="css/animate.css">
    
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/magnific-popup.css">

    <link rel="stylesheet" href="css/aos.css">

    <link rel="stylesheet" href="css/ionicons.min.css">

    <link rel="stylesheet" href="css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">

    
    <link rel="stylesheet" href="css/flaticon.css">
    <link rel="stylesheet" href="css/icomoon.css">
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body class="goto-here">
 
  <?php include("inc/top.php"); ?>	
   <?php include("inc/admin-header.php"); ?>
 
 <section class="ftco-section contact-section bg-light" >
      <div class="container" >
        <div class="row block-9">
          
          <div class="col-md-12 order-md-last d-flex" >
		  
            <form action="action/admin-product-update.php?id=<?php echo $_REQUEST['edit'] ?>" class="bg-white p-5 contact-form container" enctype="multipart/form-data" method="post">
              <?php
                  $id=$_REQUEST['edit'];
                  $sql="select * from products where proId='$id'";
                  $result=mysqli_query($con,$sql);
                  $row=mysqli_fetch_array($result);  


                  // $a=$row['catId'];
         
                  // $name="select * from categories where catId='$a'";
                  // $rname=mysqli_query($con,$name);
                  // $fname=mysqli_fetch_array($rname);


              // $match=$fname['catName'];
            ?>  
            
                <p class="text-center text-dark" style="font-size:40px;">Product Update </p>
                <div class="form-group" >
                        <label  for="pname" class="text-dark" > Product Name</label>
                        <input type="text" class="form-control" id="proName" name="proName" value="<?php echo $row['proName']; ?>" required>
                </div>
                      
                <div class="form-group" >
                        <label  for="price" class="text-dark" > Product Price(&#8377;)</label>
                        <input type="text" class="form-control" id="proPrice" name="proPrice" value="<?php echo $row['proPrice']; ?>" required>
                </div>

                <div class="form-group" >
                        <label  for="weight" class="text-dark" > Product Weight(kg)</label>
                        <input type="text" class="form-control" id="proWeight" name="proWeight" value="<?php echo $row['proWeight']; ?>" required>
                </div>
                
                <div class="form-group" >
                        <label  for="desc" class="text-dark" > Product Description</label>
                        <div class="form-group">
                            <textarea class="form-control" id="proDesc" name="proDesc" rows="3" ><?php echo $row['proDesc']; ?></textarea>
                        </div>
                </div>
        
                <div class="form-group">
                      <label for="image" class="text-dark">Choose Product Image</label>
                    <div class="d-flex ">  
                                <span><img class="img" style="height:100px; width:100px;" src="upimg/<?php echo $row['proImage'];?>" ></img></span>
                                <input type="file" class="form-control-file col-lg-6 d-flex m-auto" required id="proImage" name="proImage" value="<?php echo $row['proImage'];?>"> 
                    </div>
                </div>
                
                <div class="form-group" >
                        <label  for="catid" class="text-dark" > Select Category</label><br>
                        <select class="form-control" name="catId" id="catId" required>
                            <!-- <option value="" selected>Select Category</option> -->
                            <?php
                                $sql="select * from categories";
                                $result=mysqli_query($con,$sql);

                                while($r=mysqli_fetch_array($result))
                                {
                             ?>
                               <option value="<?php echo $r['catId']; ?>" <?php echo ($r['catId']==$row['catId']) ? 'selected' : '' ; ?>> <?php echo $r['catName']; ?></option>
                            <?php
                              }
                            ?>
                            <script>
                                // $("select#catId").val("<?php // echo $row['catId']; ?>");
                              </script>
                      </select>
                </div>
                
                <input type="submit" value="Update" class="btn btn-primary py-3 px-5" name="submit">
            
            </form>
          </div>
        </div>
      </div>
    </section> <!-- .section -->
	<!-- <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div> -->



  
   
<script src="js/jquery-migrate-3.0.1.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery.easing.1.3.js"></script>
<script src="js/jquery.waypoints.min.js"></script>
<script src="js/jquery.stellar.min.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/jquery.magnific-popup.min.js"></script>
<script src="js/aos.js"></script>
<script src="js/jquery.animateNumber.min.js"></script>
<script src="js/bootstrap-datepicker.js"></script>
<script src="js/scrollax.min.js"></script>
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
<script src="js/google-map.js"></script>
<script src="js/main.js"></script>

  </body>
</html>