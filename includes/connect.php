

<?php

$con=mysqli_connect('localhost','root','','mystore');
mysqli_set_charset($con, 'utf8');

if($con){
	//echo "connection successful";
	}else{
//echo "error";
	die(mysqli_error($con));
		}
?>