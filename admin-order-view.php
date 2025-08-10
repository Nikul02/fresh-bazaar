<?php include("connection.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>FRESH BAZAAR</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

	<script src='sweetalert\js\sweetalert.min.js'></script>

	<link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap"
		rel="stylesheet">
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
					<table class="table">
						<thead class="thead-dark">
							<tr class="text-center">
								<th>Order Id</th>
								<th>Order Date</th>
								<th>Grand Total(&#8377;)</th>
								<!-- <th>Quantity(Kg)</th> -->
								<th>User</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
							<?php
							$sql = "select o.*,u.* from orders o,users u where o.userId=u.userId";
							$result = mysqli_query($con, $sql);

							while ($row = mysqli_fetch_array($result)) {
								?>
								<tr class="text-dark" align="center">
									<td>
										<?php echo $row["odrId"]; ?>
									</td>
									<td>
										<?php echo $row["odrDate"]; ?>
									</td>
									<td>
										<?php echo $row["grandTotal"]; ?>
									</td>
									<!-- <td><?php echo $row["qty"]; ?> </td>  -->
									<td>
										<?php echo $row["name"]; ?>
									</td>
									<td>
										<div class="row">
											<div class="col-4">
												<a href='admin-order-detail.php?order_id=<?php echo $row['odrId']; ?>&date=<?php echo $row['odrDate']; ?>'
													class='btn btn-secondary text-light'>Detail </a>
											</div>
											<div class="col-8">
												<form method="post"
													action="action/admin-order-status.php?odrId=<?php echo $row['odrId']; ?>">
													<?php
														$class="";
														$btnval="";
														$status = $row['status'];
														if ($status == 1)
															{$class = "warning";
															$btnval = "Order Packed";}
														else if ($status == 2)
															{$class = "warning";
															$btnval="Order Transit";}
														else if ($status == 3)
															{$class = "warning";
															$btnval="Order Deliverd";}
														else if ($status >= 4)
															{$class = "success";
															$btnval="Payment Recieved";}
														else
															{$class = "danger";
															$btnval = "Order Received";}
														?>

													<button class='btn btn-<?= $class ?> text-light' type='submit'
														value="<?php echo $row['odrId']; ?>" name='dispatch'>
														<?= $btnval ?>
													</button>
												</form>
											</div>
										</div>
									</td>
								</tr>
								<?php
							}
							// $status=$_SESSION['status'];
							// $odrId_status= $_SESSION['odrId_status'];
							// if($status==1)
							// 	echo "<script> swal('Order Item Is Packed','Order Id : $odrId_status','success');</script>";
							// else if($status == 2)
							// 	echo "<script> swal('Order In Transit To Customer Address','Order Id : $odrId_status','success');</script>";
							// else if($status == 3)
							// 	echo "<script> swal('Out Of Delivery','Order Id : $odrId_status','success');</script>";
							// else if($status >= 4)
							// 	echo "<script> swal('Payment Is Recieved','Order Id : $odrId_status','success');</script>";
							
							?>

						</tbody>
					</table>

				</div>
			</div>
		</div>
	</section>

	<!-- <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div> -->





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
	<script
		src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
	<script src="js/google-map.js"></script>
	<script src="js/main.js"></script>

</body>

</html>