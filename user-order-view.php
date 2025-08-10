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


    <div class="hero-wrap hero-bread" style="background-image:url('myimage/slider/b2.jpg');">
        <div class="container">
            <div class="row no-gutters slider-text align-items-center justify-content-center">
                <div class="col-md-9 ftco-animate text-center">
                    <p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home</a></span> <span>Order</span></p>
                    <h1 class="mb-0 bread">Order</h1>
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
                            <thead class="thead-dark">
                                <tr class="text-center">
                                    
                                    <th>Order Id</th>
                                    <th>Order Date</th>
                                    <th>Order Total</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>

<?php
$sql_odr="select * from orders where userId=$_SESSION[userId] order by odrId desc";
$result_odr=mysqli_query($con,$sql_odr);
while($row_odr=mysqli_fetch_array($result_odr))
{
?>
                                        <tr>
                                            <td><?php echo $row_odr['odrId']; ?></td>
                                            <td><?php echo $row_odr['odrDate']; ?></td>
                                            <td><?php echo $row_odr['grandTotal']; ?></td>
                                            <td>
                                                <?php 
                                                    $sql_status="select * from orders where userId='$_SESSION[userId]' and odrId='$row_odr[odrId]'";
                                                    $result_status=mysqli_query($con,$sql_status);
                                                    $row_status=mysqli_fetch_array($result_status);
                                                    $u_status=$row_status['status'];
                                                    if($u_status==0)
                                                    {
                                                        echo "Order Is Applied";
                                                        echo "<div class='progress'>
                                                                    <div class='progress-bar progress-bar-striped progress-bar-animated bg-info' role='progressbar' aria-valuenow='75' aria-valuemin='0' aria-valuemax='100' style='width: 20%'></div>
                                                            </div>";
                                                    }
                                                    else if($u_status==1)
                                                    {
                                                        echo "Packing";
                                                        echo "<div class='progress'>
                                                                    <div class='progress-bar progress-bar-striped progress-bar-animated bg-warning' role='progressbar' aria-valuenow='75' aria-valuemin='0' aria-valuemax='100' style='width: 40%'></div>
                                                            </div>";
                                                    } 
                                                    else if ($u_status == 2)
                                                    {
                                                        echo "Transfer";
                                                        echo "<div class='progress'>
                                                                    <div class='progress-bar progress-bar-striped progress-bar-animated bg-dark' role='progressbar' aria-valuenow='75' aria-valuemin='0' aria-valuemax='100' style='width: 60%'></div>
                                                            </div>";
                                                    }
                                                     else if($u_status == 3) 
                                                    {
                                                        echo "Reveived";
                                                        echo "<div class='progress'>
                                                                    <div class='progress-bar progress-bar-striped progress-bar-animated bg-danger' role='progressbar' aria-valuenow='75' aria-valuemin='0' aria-valuemax='100' style='width: 80%'></div>
                                                            </div>";
                                                    }
                                                    else if ($u_status >= 4)
                                                    {
                                                        echo "Payment Success";
                                                        echo "<div class='progress'>
                                                                    <div class='progress-bar progress-bar-striped progress-bar-animated bg-success' role='progressbar' aria-valuenow='75' aria-valuemin='0' aria-valuemax='100' style='width: 1000%'></div>
                                                            </div>";
                                                    }
                                                    ?>
                                                    
                                            </td>
                                            <td>
                                               <a  href="Bill Pdf\orderbill.php?order_id=<?php echo $row_odr['odrId']; ?>" class="btn btn-warning"> <i class="fa-solid fa-file-pdf"></i> </a>
                                                <a class="btn btn-secondary text-light" href="user-order-detail.php?order_id=<?php echo $row_odr['odrId']; ?>&date=<?php echo $row_odr['odrDate'];?>">View</a>&nbsp;
                                             <!-- <a href='user-order-detail.php?order_id=<?php echo $row['odrId']; ?>&date=<?php echo $row['odrDate']; ?> class='btn btn-secondary text-light'>Detail </a> -->
                                                    <!-- <a class="btn btn-danger text-light" href="">Cancel</a> -->
                                                </td>
                                            </tr>
<?php
}
?>
                                
                                  


                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <?php include("inc/footer.php"); ?>



</body>

</html>