<link href="fontawesome\css\all.css" rel="stylesheet"/>
<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container">
	      <a class="navbar-brand" href="index.php">FRESH BAZAAR</a>
	      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>

	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">
	          <li class="nav-item active"><a href="index.php" class="nav-link">Home</a></li>
	          <li class="nav-item"><a href="about.php" class="nav-link">About</a></li>
		  <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
		
			  <li class="nav-item"><a href="shop.php" class="nav-link">shop</a></li>
					<!-- <li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" id="dropdown04" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Shop</a>
					<div class="dropdown-menu" aria-labelledby="dropdown04">
						<a class="dropdown-item" href="shop.php">Shop</a>
						<a class="dropdown-item" href="wishlist.php">Wishlist</a>
						<a class="dropdown-item" href="product-single.html">Single Product</a>
						<a class="dropdown-item" href="cart.php">Cart</a>
						<a class="dropdown-item" href="checkout.html">Checkout</a>
					</div>
					</li> -->
			<?php 
			if(!isset($_SESSION['userId']))
			{	
			?>	
			  <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
			  <li class="nav-item"><a href="register.php" class="nav-link">Register</a></li>
			<?php } ?>
		
<!-- Admin Side Menu -->
			   <!-- <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="dropdown04" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Admin</a>
              <div class="dropdown-menu" aria-labelledby="dropdown04">
              	<a class="dropdown-item" href="admin-product-add.php">Add Product</a>
              	<a class="dropdown-item" href="admin-category-add.php">Add Category</a>
                <a class="dropdown-item" href="admin-product-view.php">view Product</a>
                <a class="dropdown-item" href="admin-category-view.php">View Category</a>
				<a class="dropdown-item" href="admin-order-view.php">View Order</a>
				<a class="dropdown-item" href="admin-user-view.php">View User</a>
				<a class="dropdown-item" href="admin-review-view.php">View Review</a>    
			</div>
            </li> -->
			
			<!-- <li><span><i class="fa-solid fa-heart" style="color: #000000;"></i></span></li> -->
			  <?php 
			if(isset($_SESSION['userId']))
			{
				?>


			<li class="nav-item"><a href="checkout.php" class="nav-link">Checkout</a></li>

			<li class="nav-item"><a href="wishlist.php" class="nav-link"><i class="fa-solid fa-heart"></i>[ <span id='wishcount'></span>]</a></li>
			<li class="nav-item"><a href="cart.php" class="nav-link"><i class="fa-solid fa-cart-shopping"></i>[ <span id="cartcount"></span> ]</a></li>
			
			<li class="nav-item cta cta-colored ">
				<a class="nav-link" href="profile.php">
				<i class="fa-solid fa-user" style="font-size:20px;"></i>
				</a>
			</li>
			  
			
			<?php	
			}  
			else{

			}
			?>
	        </ul>
	      </div>
	    </div>
	  </nav>
	  <script>
		cartcount();
			function cartcount()
			{
				xml = new XMLHttpRequest();
				xml.open("POST","cartcount.php?uid=<?php echo $_SESSION["userId"]; ?>",true);
				xml.send();

				xml.onreadystatechange = function()
				{
					if(xml.readyState == 4 && xml.status == 200)
					{
						document.getElementById("cartcount").innerHTML = xml.responseText;
						//document.getElementById("wishcount").innerHTML = xml.responseText;
					}
				}

			}
hi();
			function hi()
			{
			
				a = new XMLHttpRequest();
				a.onreadystatechange = function()
				{
					document.getElementById('wishcount').innerHTML=a.responseText;
				}
				a.open("POST","wishcount.php?uid=<?php echo $_SESSION['userId']; ?>",true);
				a.send();
				
				// alert("4");
				// var v="Dalwadi";
			//	document.getElementById("wishcount").innerText=v;
				
			}
			
		</script>
   