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
  <?php include("inc/top.php"); ?>	
    <!-- Header -->
<?php include("inc/header.php"); ?>
    <!-- End Header -->
    <div class="hero-wrap hero-bread" style="background-image: url('myimage/slider/b2.jpg');">
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
          	<p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home</a></span> <span>Contact us</span></p>
            <h1 class="mb-0 bread">Contact us</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section contact-section bg-light">
      <div class="container">
      	<div class="row d-flex mb-5 contact-info">
          <div class="w-100"></div>
          <div class="col-md-4 d-flex">
          	<div class="info bg-white p-4">
	            <p><span>Address : </span>202,  Swapna Shruti Society, behind Chamunda  Complex, SG High Cross road, Amhebdabad</p>
	          </div>
          </div>
          <div class="col-md-4 d-flex">
          	<div class="info bg-white p-4">
	            <p><span>Phone:</span> <a href="tel://1234567920">+ 8153882575 </a></p>
	          </div>
          </div>
          <div class="col-md-4 d-flex">
          	<div class="info bg-white p-4">
	            <p><span>Email:</span> <a href="mailto:info@yoursite.com">freshbazaar@gmail.com</a></p>
	          </div>
          </div>
         
        </div>
        <div class="row block-9">
          <div class="col-md-6 order-md-last d-flex">
            <form action="#" class="bg-white p-5 contact-form" method="post">
              <div class="form-group">
                <input type="text"  name="name" id="name" class="form-control" placeholder="Your Name">
              </div>
              <div class="form-group">
                <input type="text" name="emailId" id="emailId" class="form-control" placeholder="Your EmailId">
              </div>
              <div class="form-group">
                <input type="text"  name="subject" id="subject"class="form-control" placeholder="Subject">
              </div>
              <div class="form-group">
                <textarea  name="message" id="message" cols="30" rows="7" class="form-control" placeholder="Message"></textarea>
              </div>
              <div class="form-group">
                <input type="submit" value="Send Message" class="btn btn-primary py-3 px-5" name="submit">
              </div>
            </form>
<?php

if (isset($_POST["submit"])) {

  $name = $_POST['name'];
  $emailId = $_POST['emailId'];
  $subject = $_POST['subject'];
  $message = $_POST['message'];


  // echO $name;
  // echo $emailId;
  // echo $subject;
  // echo $message;
  $in = "insert into enquirys(name,emailId,message,subject) values('$name','$emailId','$message','$subject')";
  $result = mysqli_query($con, $in);

  if ($result) {
    echo "<script> alert('Your Message is Send Success !'); </script>";
    }
  echo mysqli_error($con);

}


?>

          
          </div>

          <div class="col-md-6 d-flex">
          	<div class="col-md-12 img img2" class="bg-white"style="background-image: url('myimage/slider/cu.jpg');"></div>
          </div>
        </div>
      </div>
    </section>
    <!-- Footer -->
    <?php include("inc/footer.php"); ?>
  <!-- End Footer  -->
  </body>
</html>