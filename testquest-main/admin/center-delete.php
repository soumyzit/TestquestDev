<?php
include('include/configure.php');
if(!in_array("9", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['cid']))
{
	$center_id=decrypt_string($_GET['cid']);
	$update=mysqli_query($con,"DELETE FROM center where center_id='$center_id'");
	if($update)
	{
		redirect_to("center.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>