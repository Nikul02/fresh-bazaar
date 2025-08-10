    <?php
    include('../connection.php');

    
    $email=$_POST['email'];
    $pass=$_POST['pass'];
    
    $sql="select * from users where emailId='$email'";
    $result=mysqli_query($con,$sql);
    $count=mysqli_num_rows($result);

    if($count)
    {
        $u=mysqli_fetch_array($result);
        $upass=$u['pass'];
            if($pass==$upass)
            {
                echo "<script> alert('Login Success 💚💚💚')</script>";
                echo "<script> window.location.href='../index.php' </script>";
            }
            else
            {
                echo "<script> alert('Password Incorrect 💔💔💔')</script>";
                echo "<script> window.location.href='../login.php' </script>";
            }
       // echo $upass;
    }
    else
    {
        echo "<script> alert('Email-Id is not register 🚫🚫🚫 Please Register your email-Id')</script>";
        echo "<script> window.location.href='../register.php' </script>";
    }
?>