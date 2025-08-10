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
   <body>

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
							<?php
                          $sql="select * from products";
                          $result=mysqli_query($con,$sql);

                          while($row=mysqli_fetch_array($result))
                          {
							?>
						      <tr class="text-dark">
						        <td><?php echo $row["proId"]; ?></td>
						        <td> <?php echo $row["proName"]; ?></td>
						        <td><?php echo $row["proPrice"]; ?></td>
						        <td class="image-prod"><img class="img" src="upimg/<?php echo $row["proImage"]; ?>" onerror='this.src="upimg/logo.png"'></img></td> 

                    <?php
                    $id=$row['catId'];
                    $cmd="select * from categories where catId='$id'";
                    $ans=mysqli_query($con,$cmd);
                    while($name=mysqli_fetch_array($ans))
                    {
                      echo "<td>".$name['catName']."</td>";
                    }
                    ?>
                    <td>
                            <a class="btn btn-secondary text-light" href="admin-product-update.php?edit=<?php echo $row['proId']; ?>">Edit</a>&nbsp;
                            <a class="btn btn-danger text-light" href="action/admin-product-delete.php?id=<?php echo $row['proId']; ?>" onclick="return chkprodelete()">Delete</a>
                    </td>
                  </tr>
							<?php
            		                }
 							?>
               			  
						    </tbody>
						</table>
 <script>
 function chkprodelete()
 {
  return confirm('Do you want to delete product');
 }
 </script>
					  <!-- </div> -->
    			</div>
    		</div>
		</div>
	</section>

</body>
</html>
	<!-- <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div> -->



  <?php include 'inc/footer.php' ?>