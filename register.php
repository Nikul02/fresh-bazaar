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
  
   
 <section class="ftco-section contact-section bg-light" >
      <div class="container">
        <div class="row block-9">
          
          <div class="col-md-12 order-md-last d-flex" >
		  
            <form action="action/register.php" class="bg-white p-5 contact-form container" method="post" >
          <p class="text-center text-dark" style="font-size:40px;">Registration </p>
			<div class="form-group" >
				<label  for="name" class="text-dark" > Enter Name</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Enter Your Name" required>
				
            </div>

              <div class="form-group">
				<label  for="dob" class="text-dark"> Enter Date of Birth </label>
                <input type="date" class="form-control" id="dob" name="dob" placeholder="Enter Date of Birth" required>
              </div>
             

              <label class="text-dark" > Select Gender</label><br>
              <div class="form-group d-flex" >
				
  <div class="form-check">
  <input class="form-check-input" type="radio" name="gender" id="gender" value="Male" required>
  <label class="form-check-label" for="male">
    Male &nbsp;&nbsp;&nbsp;
  </label>
</div>
<div class="form-check">
  <input class="form-check-input" type="radio" name="gender" id="gender" value="Female" required> 
  <label class="form-check-label" for="female">
    Female
  </label>  
</div>     
                </div>

            
            <div class="form-group" >
				<label  for="mob" class="text-dark" > Enter Mobile No</label>
                <input type="text" class="form-control" id="mobileNo" name="mobileNo" placeholder="Enter Mobile No" required>
            </div>

            
            <div class="form-group" >
				<label  for="add" class="text-dark" > Enter Address</label>
           <div class="form-group">
             <textarea class="form-control" id="address" name="address" rows="3" for="add" required></textarea>
            </div>
      
      </div>

            <div class="form-group" >
				<label  for="email" class="text-dark" > Enter Email id</label>
                <input type="email" class="form-control" id="emailId" name="emailId" placeholder="Enter Email Id" required>
            </div>

            <div class="form-group" >
				<label  for="pass" class="text-dark" > Enter Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" required>
            </div>
            
            <div class="form-group" >
				<label  for="cpasss" class="text-dark" > Re-enter Password</label>
                <input type="password" class="form-control" id="cpassword" name="cpassword" placeholder="Re-enert Password" required>
            </div>


                <input type="submit" value="Register" class="btn btn-primary py-3 px-5" name="submit">
              </div>
             
            </form>
          
          </div>
        </div>
      </div>
    </section> <!-- .section -->
	<div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>



  
   
   <script src="js/jquery.min.js"></script>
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