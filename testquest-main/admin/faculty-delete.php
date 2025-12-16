<?php
include('include/configure.php');
if(!in_array("10", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['fid']))
{
	$faculty_id=decrypt_string($_GET['fid']);
	$update=mysqli_query($con,"DELETE FROM faculty where faculty_id='$faculty_id'");
	if($update)
	{
		redirect_to("faculty.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>