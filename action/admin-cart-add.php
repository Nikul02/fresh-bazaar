<?php
include('../connection.php');
session_start();
if(!isset($_SESSION['userId']))
{
    echo "True";
}
else{
    echo "False";
}

?>