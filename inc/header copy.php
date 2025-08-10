<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container">
	      <a class="navbar-brand" href="index.html">FRESH BAZAAR</a>
	      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>

	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">
	          <li class="nav-item active"><a href="index.php" class="nav-link" >Home</a></li>
	          <li class="nav-item"><a href="about.php" class="nav-link">About</a></li>
					<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" id="dropdown04" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Shop</a>
					<div class="dropdown-menu" aria-labelledby="dropdown04">
						<a class="dropdown-item" href="shop.php">Shop</a>
						<a class="dropdown-item" href="wishlist.php">Wishlist</a>
						<a class="dropdown-item" href="product-single.html">Single Product</a>
						<a class="dropdown-item" href="cart.php">Cart</a>
						<a class="dropdown-item" href="checkout.html">Checkout</a>
					</div>
					</li>
					
			  <li class="nav-item"><button onclick="displogin()" id="displogin" class="nav-link">Login</button></li>
			  <li class="nav-item"><a href="register.php" class="nav-link">Register</a></li>
			
	<!--		
			   <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="dropdown04" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Shop</a>
              <div class="dropdown-menu" aria-labelledby="dropdown04">
              	<a class="dropdown-item" href="shop.html">Shop</a>
              	<a class="dropdown-item" href="wishlist.html">Wishlist</a>
                <a class="dropdown-item" href="product-single.html">Single Product</a>
                <a class="dropdown-item" href="cart.html">Cart</a>
                <a class="dropdown-item" href="checkout.html">Checkout</a>
              </div>
            </li>
-->
			  <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
	          <li class="nav-item cta cta-colored"><a href="cart.html" class="nav-link"><span class="icon-shopping_cart"></span>[0]</a></li>

	        </ul>
	      </div>
	    </div>
	  </nav>


<!-- Edit modal 
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal">
  Edit Modal
</button>-->

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="editModalLabel">Edit Record</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

	 	
 <section class="ftco-section contact-section bg-light" style="height:100vh;">
      <div class="container">
        <div class="row block-9">
          
          <div class="col-md-12 order-md-last d-flex" >
		  
            <form action="#" class="bg-white p-5 contact-form container" >
          <p class="text-center text-dark" style="font-size:40px;">Admin Login</p>
				<div class="form-group" >
				<label  for="email" class="text-dark" > Enter Email Address</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="Your Email Address">
				
              </div>
              <div class="form-group">
			  
				<label  for="pass" class="text-dark"> Enter Password </label>
                <input type="text" class="form-control" id="pass" name="pass" placeholder="Your Password">
              </div>
              
              <a href="register.php" class="btn btn-primary py-3 px-5">Register</a>
           <a href="register.php" class="btn btn-primary py-3 px-5">Register</a>
              </div>
            </form>
          
          </div>
        </div>
      </div>
    </section> <!-- .section -->
	<
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>




	  <script>
	function displogin()
	{
		// alert("hi");
		// box = document.getElementById("box");
		// // box.style.backgroundColor = "red";
		// if(box.style.display == "none")
		// 	box.style.display = "";
		// if(box.style.display == "")
		// 	box.style.display = "none";

			$("#editModal").modal("toggle");
	}
	</script>
   