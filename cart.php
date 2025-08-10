<?php include("connection.php");
// session_start();
// echo $_SESSION['userId'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>FRESH BAZAAR</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<script src="js/main.js"></script>

	<script src="jquery.min"></script>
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

	<?php include("inc/header.php"); ?>


	<div class="hero-wrap hero-bread" style="background-image: url('myimage/slider/b2.jpg');">
		<div class="container">
			<div class="row no-gutters slider-text align-items-center justify-content-center">
				<div class="col-md-9 ftco-animate text-center">
					<p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home</a></span> <span>Cart</span></p>
					<h1 class="mb-0 bread">My Cart</h1>
				</div>
			</div>
		</div>
	</div>

	<section class="ftco-section ftco-cart">
		<div class="container">
			<div class="row">
				<div class="col-md-12 ftco-animate">
					<div class="cart-list">
						<table class="table">
							<thead class="thead-primary">
								<tr class="text-center">
									<th></th>
									<th>Cart Id</th>
									<th>Product Image</th>
									<th>Product name</th>
									<th>Price</th>
									<th>Quantity</th>
									<th>Total</th>
								</tr>
							</thead>
							<tbody>
								<?php
								if (isset($_SESSION['userId'])) {
									$sql = "select p.*,a.* from products p,addtocarts a where a.proId=p.proId and a.userId='" . $_SESSION['userId'] . "'";
									$result = mysqli_query($con, $sql);
									$count = mysqli_num_rows($result);
									//echo $count;
									$subtotal;
									$_SESSION['cart'] = $count;
									$subtotal = 0;
									while ($r = mysqli_fetch_array($result)) {
										$price = $r['proPrice'];
										$weight = $r['qty'];
										$total = $price * $weight;

										?>
										<tr>
											<td class="product-remove"><a
													href="action/user-cart-delete.php?cart-del=<?php echo $r['cartId']; ?>"><span
														class="ion-ios-close"></span></a></td>
											<td>
												<?php echo $r['cartId']; ?>
											</td>
											<td class="image-prod"><img class="img" src="upimg/<?php echo $r["proImage"]; ?>"
													onerror='this.src="upimg/logo.png"'></img></td>
											<td>
												<?php echo $r['proName']; ?>
											</td>
											<td>
												<?php echo $r['proPrice']; ?>
											</td>
											<td>
												<div class="input-group mb-3">
													<span class="input-group-btn mr-2">
														<button type="button" class="quantity-left-minus btn" id="dec"
															data-type="minus" data-proid="<?= $r["proId"] ?>">
															<i class="ion-ios-remove"></i>
														</button>
													</span>
													<input type="text" name="quantity" id="quantity"
														class="quantity form-control input-number"
														value="<?php echo $r['qty']; ?>" min="1" max="100" style='width: 50px;'>
													<span class="input-group-btn ml-2">
														<button type="button" class="quantity-right-plus btn" id="inc"
															data-type="plus" data-proid="<?= $r["proId"] ?>">
																	<i class="ion-ios-add"></i>
																</button>
															</span>


														</div>
													</td>
													<td>
												<?php echo $total; ?>
											</td>
										</tr>

										<?php
										$subtotal = $subtotal + $total;
									}
									//									echo $subtotal;	
// echo "<tr class='bg-danger'>".$subtotal."</tr>";
									echo "<tr><td colspan=6 class='h2'> Grand Total<td class='text-danger h3'>" . $subtotal . "</td></tr>";
									echo "<tr><td colspan=7 class='h2'><a href='checkout.php'class='btn btn-secondary text-light w-75'>Checkout </a></td></tr>";
								} else {

								}
								?>


							</tbody>
						</table>
					</div>
				</div>
			</div>
			<!-- <div class="row justify-content-end">
				<div class="col-lg-4 mt-5 cart-wrap ftco-animate">
					<div class="cart-total mb-3">
						<h3>Coupon Code</h3>
						<p>Enter your coupon code if you have one</p>
						  <form action="#" class="info">
				  <div class="form-group">
					  <label for="">Coupon code</label>
					<input type="text" class="form-control text-left px-3" placeholder="">
				  </div>
				</form>
					</div>
					<p><a href="checkout.html" class="btn btn-primary py-3 px-4">Apply Coupon</a></p>
				</div>
				<div class="col-lg-4 mt-5 cart-wrap ftco-animate">
					<div class="cart-total mb-3">
						<h3>Estimate shipping and tax</h3>
						<p>Enter your destination to get a shipping estimate</p>
						  <form action="#" class="info">
				  <div class="form-group">
					  <label for="">Country</label>
					<input type="text" class="form-control text-left px-3" placeholder="">
				  </div>
				  <div class="form-group">
					  <label for="country">State/Province</label>
					<input type="text" class="form-control text-left px-3" placeholder="">
				  </div>
				  <div class="form-group">
					  <label for="country">Zip/Postal Code</label>
					<input type="text" class="form-control text-left px-3" placeholder="">
				  </div>
				</form>
					</div>
					<p><a href="checkout.html" class="btn btn-primary py-3 px-4">Estimate</a></p>
				</div>
				<div class="col-lg-4 mt-5 cart-wrap ftco-animate">
					<div class="cart-total mb-3">
						<h3>Cart Totals</h3>
						<p class="d-flex">
							<span>Subtotal</span>
							<span>$20.60</span>
						</p>
						<p class="d-flex">
							<span>Delivery</span>
							<span>$0.00</span>
						</p>
						<p class="d-flex">
							<span>Discount</span>
							<span>$3.00</span>
						</p>
						<hr>
						<p class="d-flex total-price">
							<span>Total</span>
							<span>$17.60</span>
						</p>
					</div>
					<p><a href="checkout.html" class="btn btn-primary py-3 px-4">Proceed to Checkout</a></p>
				</div>
			</div> -->
		</div>
	</section>


	<?php include("inc/footer.php"); ?>


	<script>
		$(document).ready(function () {

			var quantitiy = 0;
			$('.quantity-right-plus').click(function (e) {
				proid = this.getAttribute("data-proid");
				// Stop acting like a button
				// e.preventDefault();
				// Get the field name
				var quantity = parseInt($('#quantity').val()) + 1;

				// If is not undefined

				// $('#quantity').val(quantity);

				// Increment

				$.ajax({
					url: "cart-inc-dec.php?uid=<?php echo $_SESSION['userId']; ?>&opr=plus&qty=" + quantity + "&proid="+proid,
					async: true,
					method: "POST",
					success: function (response) {
						$("#quantity").val(response);
						window.location.href = window.location.href;
						cartcount();
					}
				});

			});

			$('.quantity-left-minus').click(function (e) {
				
				proid = this.getAttribute("data-proid");

				var quantity = parseInt($('#quantity').val());
				// If is not undefined

				// Increment
				if (quantity > 0) {
					quantity = quantity - 1;
					// $('#quantity').val(quantity);
				}


				$.ajax({
					url: "cart-inc-dec.php?uid=<?php echo $_SESSION['userId']; ?>&opr=minus&qty=" + quantity + "&proid="+proid,
					async: true,
					method: "POST",
					success: function (response) {
						$("#quantity").val(response);
						window.location.href = window.location.href; 
						// cartcount();							
					}
				});
			});

		});
	</script>

</body>

</html>