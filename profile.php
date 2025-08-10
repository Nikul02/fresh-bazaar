<?php
include("connection.php");
?>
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

    <?php include("inc/header.php"); ?>
      
    
    <section class="ftco-section ">
			<div class="container">
				<div class="row">
    			<div class="col-md-12">
                        <form action="" method='post'>
	    				<table class="table w-100 mh-25">
						    <thead class="thead-dark">
						      <tr class="text-center">
						        <th colspan=2>Profile Detail</th>
						      </tr>
						    </thead>
						    <tbody>
            <?php
            $id=$_SESSION['userId'];
                $sql="select * from users where userId='$id'";
                $result=mysqli_query($con,$sql);
                $row=mysqli_fetch_array($result);
            ?>
						        <tr class="text-dark">
						            <td>User ID</td>
						            <td><?php echo $row['userId'];?></td>
                                </tr>

                                <tr class="text-dark">
                                <td>Name</td>
                                <td><?php echo $row['name'];?></td>
                                
                                <tr class="text-dark">
                                <td>Gender</td>
                                <td><?php echo $row['gender'];?></td>
                                
                                <tr class="text-dark">
                                <td>Date Of Birth </td>
                                <td><?php echo $row['dob'];?></td>
                                
                                <tr class="text-dark">
                                <td>Address</td>
                                <td><?php echo $row['address'];?></td>
                                
                                <tr class="text-dark">
                                <td>Mobile Number</td>
                                <td><?php echo $row['mobileNo'];?></td>
                                
                                <tr class="text-dark">
                                <td>Email Address</td>
                                <td><?php echo $row['emailId'];?></td>
                                
                                <tr>
                                  <td colspan=2><a href="user-order-view.php" class="btn btn-dark w-25">My Order</a></td>
                                </tr>

                                <tr class="text-dark">
                                  <td ><a  href='profile-update.php' class="btn btn-dark">Update </a></td>
                                  <td ><a  href='action/logout.php' class="btn btn-dark"> Log Out </a></td>
                                </tr>
						    </tbody>
						  </table>
                        </form>
    			</div>
    		</div>
			</div>
	</section>

<?php include("inc/footer.php"); ?>
