<?php include("connection.php"); ?>

<!DOCTYPE html>
<html lang="en">

<head>
	<title>Vegefoods - Free Bootstrap 4 Template by Colorlib</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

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
	<?php
	include("inc/top.php");
	include("inc/header.php");
	?>
	<!-- END nav -->

	<div class="hero-wrap hero-bread" style="background-image: url('images/bg_1.jpg');">
		<div class="container">
			<div class="row no-gutters slider-text align-items-center justify-content-center">
				<div class="col-md-9 ftco-animate text-center">
					<p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home</a></span> <span class="mr-2"><a
								href="index.html">Product</a></span> <span>Product Single</span></p>
					<h1 class="mb-0 bread">Product Single</h1>
				</div>
			</div>
		</div>
	</div>

	<section class="ftco-section">
		<div class="container">
			<div class="row">
				<?php
				if (isset($_REQUEST['desc'])) {
					$proId = $_REQUEST['desc'];
					$sql = "select * from products where proId='$proId'";
					$result = mysqli_query($con, $sql);
					$row = mysqli_fetch_array($result);
					?>
					<div class="col-lg-6 mb-5 ftco-animate">
						<a href="<?php echo 'upimg/' . $row['proImage']; ?>" class="image-popup"
							style='background:white;'><img src="<?php echo 'upimg/' . $row['proImage']; ?>"
								class="img-fluid" alt="Image file is wrong !" onerror="this.src='upimg/logo.png'"></a>
					</div>
					<div class="col-lg-6 product-details pl-md-5 ftco-animate">
						<form action="action/user-cart-add.php?pid=<?php echo $row['proId']; ?>&page=product-single"
							method='post'>

							<h3>
								<?php echo $row['proName']; ?>
							</h3>
							<div class="rating d-flex">
								<p class="text-left mr-4">
									<a href="#" class="mr-2">5.0</a>
									<a href="#"><span class="ion-ios-star-outline"></span></a>
									<a href="#"><span class="ion-ios-star-outline"></span></a>
									<a href="#"><span class="ion-ios-star-outline"></span></a>
									<a href="#"><span class="ion-ios-star-outline"></span></a>
									<a href="#"><span class="ion-ios-star-outline"></span></a>
								</p>
								<p class="text-left mr-4">
									<a href="#" class="mr-2" style="color: #000;">100 <span
											style="color: #bbb;">Rating</span></a>
								</p>
								<p class="text-left">
									<a href="#" class="mr-2" style="color: #000;">500 <span
											style="color: #bbb;">Sold</span></a>
								</p>
							</div>
							<p class="price"><span>&#8377;
									<?php echo $row['proPrice']; ?>
								</span><sub>&nbsp;&nbsp;Per Kg</sub></p>
							<p>
								<?php echo $row['proDesc']; ?>
							</p>
							<div class="row mt-4">
								<div class="col-md-6">
									<div class="form-group d-flex">
										<div class="select-wrap">
											<!-- <div class="icon"><span class="ion-ios-arrow-down"></span></div> -->
											<!-- <select name="" id="" class="form-control">
						  <option value="">Small</option>
						<option value="">Medium</option>
						<option value="">Large</option>
						<option value="">Extra Large</option>
					  </select> -->
										</div>
									</div>
								</div>

								<div class="w-100"></div>
								<div class="input-group col-md-6 d-flex mb-3">
									<span class="input-group-btn mr-2">
										<button type="button" class="quantity-left-minus btn" id="dec" data-type="minus"
											data-field="">
											<i class="ion-ios-remove"></i>
										</button>
									</span>
									<?php
									if (isset($_SESSION['userId'])) {
										$cmd = "select * from addtocarts where proId = $proId and userId = '$_SESSION[userId]'";
										$result = mysqli_query($con, $cmd);
										$addc = mysqli_fetch_array($result);
									}
									?>
									<input type="text" id="quantity" name="quantity" class="form-control input-number"
										disabled value="<?php echo isset($addc['qty']) ? $addc['qty'] : "0"; ?>" min="1"
										max="100">
									<span class="input-group-btn ml-2">
										<button type="button" class="quantity-right-plus btn" id="inc" data-type="plus"
											data-field="">
											<i class="ion-ios-add"></i>
										</button>
									</span>
								</div>

								<script>


								</script>
								<div class="w-100"></div>
								<div class="col-md-12">
									<p class="text-success">In stock</p>
								</div>
							</div>
							<!-- <p><a href="action/user-cart-add.php?padd=<?php //echo $row['proId']; ?>" class="btn btn-primary py-3 px-5">Add to Cart</a></p> -->
							<!--<p><button class="btn btn-primary"> Add to Cart</button></p> -->
							<input type="submit" value="Add to Cart" class="btn btn-primary py-3 px-5" name="submit">
					</div>
					</form>
					<?php
				}
				// else
				// {
				// 	echo "<script> alert('Please Login First !  To show this Description'); window.location.href='shop.php'</script>";
				// }
				?>
			</div>
		</div>
	</section>


	<section class="ftco-section ftco-no-pt ftco-no-pb py-5 bg-light">
		<div class="container py-4">
			<div class="row d-flex justify-content-center py-5">
				<div class="col-md-12">
					<h2 style="font-size: 22px;" class="mb-0">Review</h2>
				</div>
				<div class="col-md-12">
					<div class="col-md-12 d-flex align-items-center">
						<!-- <div class="col-md-12 d-flex bg-danger align-items-center mh-25">
					hello
					</div> -->
						<table class="table table-bordered">
							<?php
							$proId = $_REQUEST['desc'];
							$sql_rev = "select r.*,u.* from reviews r,users u where r.userId=u.userId and proId=$proId ORDER BY r.reviewId desc limit 3";
							$result_rev = mysqli_query($con, $sql_rev);
							while ($row = mysqli_fetch_array($result_rev)) {
								?>

								<tr>
									<td rowspan=2 style="width:10%; p-50 bg-danger"><i class="fa-solid fa-user-secret"
											style="font-size:40px; color:black;"></i> </td>
									<td>
										<b>
											<?php echo $row['name']; ?>
										</b>&nbsp;&nbsp;&nbsp;
										<?php echo $row['reviewDate']; ?>
									</td>

								</tr>

								<tr>
									<td style="align-items:center;">
										<?php echo $row['comment']; ?>
									</td>

								</tr>

								<tr>
									<td colspan=2>&nbsp;</td>
								</tr>
								<?php
							}
							echo mysqli_error($con);
							?>
						</table>

					</div>
				</div>
				<div class="col-md-12 d-flex align-items-center">
					<form action="action/user-review-add.php?reviewId=<?php echo $_REQUEST['desc']; ?>" method="post"
						class="subscribe-form">
						<div class="form-group d-flex">
							<input type="text" class="form-control" id="review" name="review" style="display:inline"
								placeholder='Enter Your Review'>
							<input type="submit" value="SEND" class="submit px-3">
						</div>
					</form>
				</div>
			</div>
		</div>
	</section>

	<!-- Review -->
	<section class="ftco-section ftco-no-pt ftco-no-pb py-5 bg-light">
		<div class="container py-4">

			<div class="row d-flex justify-content-center py-5">
				<!-- <div class="col-md-12 d-flex align-items-center">


					<div class="row" style="width:100%">
						<form action="action/user-review-add.php?reviewId=<?php echo $_REQUEST['desc']; ?>"
							method="post" class="subscribe-form">
							<div class="col-8">
								<input class="form-control" id="review" name="review" style="display:inline"
									placeholder='Enter Your Review'></input>
							</div>
							<div class="col-4">
								<button class='btn btn-secondary text-light w-50'>Send</button>
							</div>
						</form>
					</div>

				</div> -->
				<!-- Display  Review -->
				<div class="col-md-12 d-flex align-items-center">
					<!-- <div class="col-md-12 d-flex bg-danger align-items-center mh-25">
					hello
					</div> -->
					<!-- <table width=70% style="top:50%; left:50%; position:relative; transform:translate(-50%,-50%);"> -->
						<?php
						$proId = $_REQUEST['desc'];
						$sql_rev = "select r.*,u.* from reviews r,users u where r.userId=u.userId and proId=$proId ORDER BY r.reviewId desc limit 3";
						$result_rev = mysqli_query($con, $sql_rev);
						while ($row = mysqli_fetch_array($result_rev)) {
							?>

							<!-- <tr>
								<td rowspan=2 style="width:10%; p-50 bg-danger"><i class="fa-solid fa-user-secret"
										style="font-size:40px; color:black;"></i> </td>
								<td>
									<b>
										<?php echo $row['name']; ?>
									</b>&nbsp;&nbsp;&nbsp;
									<?php echo $row['reviewDate']; ?>
								</td>

							</tr>

							<tr>
								<td style="align-items:center;">
									<?php echo $row['comment']; ?>
								</td>

							</tr>

							<tr>
								<td colspan=2>&nbsp;</td>
							</tr> -->
							<section class="p-0 text-center text-lg-start shadow-1-strong rounded">
								<div class="row d-flex justify-content-center">
									<div class="col-md-10">
										<div class="card-body m-0">
											<div class="row">
												<div
													class="col-lg-1 table-bordered d-flex justify-content-center align-items-center mb-2 mb-lg-0">
													<img src="upimg/222.jpg" class="rounded-circle img-fluid shadow-1"
														alt="woman avatar" width="60" height="60" />
												</div>
												<div class="col-lg-11 table-bordered" style="text-align:left;">

													<p class="fw-bold lead mb-0 text-dark"><strong><?php echo $row['name']; ?></strong></p>
													<p class="fw-bold text-muted mb-0"><?php echo $row['reviewDate']; ?></p>
													<p class="text-muted fw-light mb-0">
														<?php echo $row['comment']; ?>
													</p>
												</div>
											</div>
										</div>
									</div>
								</div>
							</section>
							<?php
						}
						echo mysqli_error($con);
						?>
					<!-- </table> -->

				</div>


			</div>
		</div>
		</div>
	</section>
	<!-- background-image: url(https://mdbcdn.b-cdn.net/img/Photos/Others/background2.webp); -->

	<?php
	include("inc/footer.php");
	?>


	<!-- loader -->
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

	<script>
		$(document).ready(function () {

			var quantitiy = 0;
			$('.quantity-right-plus').click(function (e) {

				// Stop acting like a button
				// e.preventDefault();
				// Get the field name
				var quantity = parseInt($('#quantity').val()) + 1;

				// If is not undefined

				// $('#quantity').val(quantity);

				// Increment

				$.ajax({
					url: "cart-inc-dec.php?uid=<?php echo $_SESSION['userId']; ?>&opr=plus&qty=" + quantity + "&proid=<?php echo $_REQUEST["desc"]; ?>",
					async: true,
					method: "POST",
					success: function (response) {
						$("#quantity").val(response);
						cartcount();
					}
				});

			});

			$('.quantity-left-minus').click(function (e) {
				// Stop acting like a button
				// e.preventDefault();
				// Get the field name
				var quantity = parseInt($('#quantity').val());

				// If is not undefined

				// Increment
				if (quantity > 0) {
					quantity = quantity - 1;
					// $('#quantity').val(quantity);
				}


				$.ajax({
					url: "cart-inc-dec.php?uid=<?php echo $_SESSION['userId']; ?>&opr=minus&qty=" + quantity + "&proid=<?php echo $_REQUEST["desc"]; ?>",
					async: true,
					method: "POST",
					success: function (response) {
						$("#quantity").val(response);
						// cartcount();							
					}
				});
			});

		});
	</script>

</body>

</html>