<?php
include("../connection.php");
$val=$_REQUEST['odrId'];
//echo $val;

                                    if(isset($_POST['dispatch']) )
									  {
											// fetch order status
								
										$disp_id = $_POST['dispatch'];										
										$sql_status="select * from orders where odrId='$disp_id'";
										$result_status=mysqli_query($con,$sql_status);
										$row_status=mysqli_fetch_array($result_status);

										$d_status=$row_status['status'];
										// echo $d_status +1 ;
										$status = $d_status + 1; 

                                        $_SESSION['status']=$status;
                                        $_SESSION['odrId_status']=$val;
										$sql_disp="update orders set status='$status' where odrId=$disp_id";
										$result_disp=mysqli_query($con,$sql_disp);

                                        echo "<script> window.location.href='$_SERVER[HTTP_REFERER]'</script>";


									  }
									
 								
?>