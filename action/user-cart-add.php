<?php
include("../connection.php");
if(!isset($_SESSION["userId"]))
{
	header("location:../login.php");
}
else
{
	if(isset($_REQUEST["pid"]) && isset($_REQUEST["page"]))
	{
		$uid = $_SESSION["userId"];
		$pid = $_REQUEST["pid"];
		$page = $_REQUEST["page"];

		//get addtocarts detail
		$cmd = "select a.*,p.* from addtocarts a,products p where a.proId = p.proId and a.proId = '$pid' and a.userId = '$uid'";
		$result = mysqli_query($con,$cmd);
		$numrow = mysqli_num_rows($result);

		//get Poroduct detail
		
		$cmd_pro="select * from products where proId='$pid'";
		$result_pro=mysqli_query($con,$cmd_pro);
		$row_pro=mysqli_fetch_array($result_pro); 

		if($numrow > 0)
		{
			$row_addcart = mysqli_fetch_array($result);
			$qty_update = $row_addcart["qty"] + 1;
			$cmd_update = "update addtocarts set qty = '$qty_update' where cartId = '$row_addcart[cartId]' and userId = '$uid'";
			$result_update = mysqli_query($con,$cmd_update);
			if($result_update)
			{
				echo "<script>alert('Item Added Into Cart')</script>";
				if($page == "shop")
				{
					echo "<script>window.location.href = '$_SERVER[HTTP_REFERER]'</script>";
				}
				else
				{
					echo "<script>window.location.href = '../$page.php?desc=$pid'</script>";
				}
			}		
			else
			{
				echo mysqli_error($con);
			}
		}
		else
		{
			// echo "insert";
	
			$cmd_insert = "insert into addtocarts(proId,userId,qty) values('$pid','$uid','$row_pro[proWeight]')";
			$result_insert = mysqli_query($con,$cmd_insert);
			if($result_insert)
			{
				echo "<script>alert('Item Added Into Cart')</script>";
				if($page == "shop")
				{
					echo "<script>window.location.href = '$_SERVER[HTTP_REFERER]'</script>";
				}
				else
				{
					echo "<script>window.location.href = '../$page.php?desc=$pid'</script>";
				}
			}
			else
			{
				echo mysqli_error($con);
			}
		}
	}
}
?>