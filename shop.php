<?php include("connection.php"); 
// session_start();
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
   <!-- header -->
<?php include("inc/header.php"); ?>
   <!-- End header -->
    <div class="hero-wrap hero-bread" style="background-image: url('myimage/slider/b2.jpg');">
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
          	<p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home</a></span> <span>Shop</span></p>
            <h1 class="mb-0 bread">Shop</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section">
    	<div class="container">
			<div class="row">
				<div class="col-md-12 mb-5 text-center">
						<div class="active-cyan-4 mb-4">
							<input class="form-control" type="text" placeholder="Search" aria-label="Search" onkeydown="search(this)" onkeypress="search(this)" onkeyup="search(this)">
						</div>
				</div>
			</div>

		<!-- Serch Code -->
<script>

function search(txt)
{
	searchtxt = txt.value;
	proname=document.getElementsByClassName("proname");
	probox=document.getElementsByClassName("probox");

	for(i=0; i<probox.length; i++)
	{
		if(proname[i].innerText.toLowerCase().match(txt.value.toLowerCase()))
		{
			probox[i].style=display = "";
		}
		else{
			probox[i].style.display="none"
		}
	}
}
</script>
    		<div class="row justify-content-center">
    			<div class="col-md-10 mb-5 text-center">
    				<ul class="product-category">
    					<li><a href="shop.php" class="<?= isset($_REQUEST["id"]) ? "" : "active" ?>">All</a></li>
						<?php
								$cmd_cat="select * from categories";
								$ans_cat=mysqli_query($con,$cmd_cat);

								while($row_cat=mysqli_fetch_array($ans_cat))
								{
						?>
    					<li><a href="shop.php?id=<?php echo $row_cat['catId'];?>" class="<?= isset($_REQUEST["id"]) && $row_cat["catId"]==$_REQUEST["id"] ? "active" : "" ?>"><?php echo $row_cat['catName']; ?></a></li>
    					<!-- <li><a href="#">Fruits</a></li> -->
						<?php
								}
						?>
    				</ul>
    			</div>
    		</div>
			<?php
					if(isset($_REQUEST['id']))
					{
						$get=$_REQUEST['id'];
						//echo $get;
					?>

						<div class="row">
							<?php
									$sql_pro="select * from products where catId='$get'";
									$result_pro=mysqli_query($con,$sql_pro);

									while($row_pro=mysqli_fetch_array($result_pro))
									{
							?>
							<div class="col-md-6 col-lg-3 ftco-animate probox">
								<div class="product">
									<a href="product-single.php?desc=<?php echo $row_pro['proId'];?>" class="img-prod"><img class="img-fluid" src="<?php echo 'upimg/'.$row_pro['proImage'];?>" alt="Image path is wrong !">
										<!-- <span class="status">30%</span> -->
										<div class="overlay"></div>
									</a>
									<div class="text py-3 pb-4 px-3 text-center">
										<h3><a href="#" class="proname"><?php echo $row_pro['proName'];?></a></h3>
										<div class="d-flex">
											<div class="pricing">
												<p class="price"><span class="mr-2 price-dc"></span><span class="price-sale"><?php echo '&#8377;'.$row_pro['proPrice']; ?></span></p>
											</div>
										</div>
										<div class="bottom-area d-flex px-3">
											<div class="m-auto d-flex">
												<a href="product-single.php?desc=<?php echo $row_pro['proId'];?>" class="add-to-cart d-flex justify-content-center align-items-center text-center">
													<span><i class="ion-ios-menu"></i></span>
												</a>
												<a href="action/user-cart-add.php?pid=<?php echo $row_pro['proId'];?>&page=shop" class="buy-now d-flex justify-content-center align-items-center mx-1">
													<span><i class="ion-ios-cart"></i></span>
												</a>
												<a href="action/user-wishlist-add.php?wishlist=<?php echo $row_pro['proId']; ?>" class="heart d-flex justify-content-center align-items-center ">
													<span><i class="ion-ios-heart"></i></span>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
							<?php
									}
							?>
						
					<?php
					}
					else
					{
						?>

							<div class="row">
								<?php
										$sql_pro="select * from products order by rand()";
										$result_pro=mysqli_query($con,$sql_pro);

										while($row_pro=mysqli_fetch_array($result_pro))
										{
								?>
								<div class="col-md-6 col-lg-3 ftco-animate probox">
									<div class="product">
										<a href="product-single.php?desc=<?php echo $row_pro['proId']; ?>" class="img-prod"><img class="img-fluid" src="<?php echo 'upimg/'.$row_pro['proImage'];?>" alt="Image path is wrong !" onerror="this.src='upimg/logo.png'">
											<!-- <span class="status">30%</span> -->
											<div class="overlay"></div>
										</a>
										<div class="text py-3 pb-4 px-3 text-center">
											<h3><a href="#" class="proname"><?php echo $row_pro['proName'];?></a></h3>
											<div class="d-flex">
												<div class="pricing">
													<p class="price"><span class="mr-2 price-dc"></span><span class="price-sale"><?php echo '&#8377;'.$row_pro['proPrice']; ?></span></p>
												</div>
											</div>
											<div class="bottom-area d-flex px-3">
												<div class="m-auto d-flex">
													<a href="product-single.php?desc=<?php echo $row_pro['proId'];?>" class="add-to-cart d-flex justify-content-center align-items-center text-center">
														<span><i class="ion-ios-menu"></i></span>
													</a>
													<a href="action/user-cart-add.php?pid=<?php echo $row_pro['proId']; ?>&page=shop" class="buy-now d-flex justify-content-center align-items-center mx-1">
														<span><i class="ion-ios-cart"></i></span>
													</a>
													<a href="action/user-wishlist-add.php?wishlist=<?php echo $row_pro['proId']; ?>" class="heart d-flex justify-content-center align-items-center ">
														<span><i class="ion-ios-heart"></i></span>
													</a>
												</div>
    										</div>
    									</div>
    								</div>
    							</div>
								<?php
										}
								?>
							
						<?php
					}

			?>
    		</div>
    		<div class="row mt-5">

			
          <!-- <div class="col text-center">
            <div class="block-27">
              <ul>
                <li><a href="#">&lt;</a></li>
                <li class="active"><span>1</span></li>
                <li><a href="#">2</a></li>
                <li><a href="#">3</a></li>
                <li><a href="#">4</a></li>
                <li><a href="#">5</a></li>
                <li><a href="#">&gt;</a></li>
              </ul>
            </div>
          </div> -->
        </div>
    	</div>
    </section>

	<!-- Footer -->
<?php include("inc/footer.php"); ?>
	<!-- End footer -->
  </body>
</html>