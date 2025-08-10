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
   <?php include("inc/admin-header.php"); ?>

 <section class="ftco-section ">
		<div class="container">
			<div class="row">
    			<div class="col-md-12">
    				<!-- <div class="cart-list"> -->
	    				<table class="table">
						    <thead class="thead-dark">
						      <tr class="text-center">
						        <th>Product Id</th>
						        <th>Product Name</th>
						        <th>Product Price(&#8377;)</th>
						        <th>Product Image</th>
						        <th>Category	</th>
						        <th>Action</th>
						      </tr>
						    </thead>
						    <tbody>
						      <tr class="text-dark">
						        <td>1</td>
						        <td> Orange</td>
						        <td>20</td>
						        <td class="image-prod"><div class="img" style="background-image:url(myimage/orange.png);"></div></td> 
						        <td>562</td>
						        <td><button class="btn btn-secondary">Edit</button>&nbsp;<button class="btn btn-danger">Delete</button></td>
						      </tr>

               			   <tr class="text-dark">
						        <td>2</td>
						        <td> Beetroot</td>
						        <td>35</td>
						        <td class="image-prod"><div class="img" style="background-image:url(myimage/beetroot.png);"></div></td> 
						        <td>52</td>
						        <td><button class="btn btn-secondary">Edit</button>&nbsp;<button class="btn btn-danger">Delete</button></td>
						      </tr>

                 			 <tr class="text-dark">
						        <td>3</td>
						        <td> Pineapple</td>
						        <td>550</td>
						        <td class="image-prod"><div class="img" style="background-image:url(myimage/pineapple1.png);"></div></td> 
						        <td></td>
						        <td><button class="btn btn-secondary">Edit</button>&nbsp;<button class="btn btn-danger">Delete</button></td>
						      </tr>
						    </tbody>
						</table>
					  <!-- </div> -->
    			</div>
    		</div>
		</div>
	</section>

	<!-- <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div> -->



  <?php include 'inc/footer.php' ?>