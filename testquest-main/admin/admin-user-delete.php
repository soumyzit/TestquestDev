<?php
include('include/configure.php');
if(!in_array("16.4", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['admin_id']))
{
	$admin_id=decrypt_string($_GET['admin_id']);
	$update=mysqli_query($con,"DELETE FROM admin where admin_id='$admin_id'");
	if($update)
	{
		redirect_to("user.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>