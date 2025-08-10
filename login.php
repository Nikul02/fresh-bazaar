<?php include("connection.php"); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <title>FRESH BAZAAR</title>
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


  <section class="ftco-section contact-section bg-light" style="height:100vh;">
    <div class="container">
      <div class="row block-9">

        <div class="col-md-12 order-md-last d-flex">

          <form action="#" class="bg-white p-5 contact-form container" method="post">
            <p class="text-center text-dark" style="font-size:40px;">Login</p>
            <div class="form-group">
              <label for="email" class="text-dark"> Email Address</label>
              <input type="text" class="form-control" id="email" name="email" placeholder="Enter Email Address"
                value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required>

            </div>
            <div class="form-group">

              <label for="pass" class="text-dark"> Password </label>
              <input type="password" class="form-control" id="pass" name="pass" placeholder="Enter Password"
                value="<?php echo isset($_POST['pass']) ? $_POST['pass'] : ''; ?>" required>
            </div>

            <input type="submit" value="Login" class="btn btn-primary py-3 px-5" name="submit">

            <a href="register.php" class="btn btn-primary py-3 px-5">Register</a>
        </div>
        </form>

      </div>
    </div>
    </div>
  </section> <!-- .section -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
      <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
      <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10"
        stroke="#F96D00" />
    </svg></div>

  <?php

  if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    $sql_user = "select * from users where emailId='$email'";
    $result_user = mysqli_query($con, $sql_user);
    $count_user = mysqli_num_rows($result_user);


    $sql_admin = "select * from admins where emailId='$email'";
    $result_admin = mysqli_query($con, $sql_admin);
    $count_admin = mysqli_num_rows($result_admin);


    if ($count_user) {
      echo "user";
      $u = mysqli_fetch_array($result_user);
      $upass = $u['pass'];
      $uId = $u['userId'];
      if ($pass == $upass) {
        echo "<script> alert('Login Success 💚💚💚')</script>";
        $_SESSION["userId"] = $uId;
        echo "<script> window.location.href='index.php' </script>";

      } else {
        echo "<script> alert('Password Incorrect 💔💔💔')</script>";
      }
    } else if ($count_admin) {
      $a = mysqli_fetch_array($result_admin);
      $apss = $a['adminPass'];
      if ($pass == $apss) {
        echo "<script> alert('Login Success 💚💚💚');</script>";
        echo "<script> window.location.href='admin-home.php' </script>";
      } else {
        echo "<script> alert('Password Incorrect 💔💔💔')</script>";
      }
    } else {
      echo "🚫🚫 Email id is not register.";
    }

  }
  ?>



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