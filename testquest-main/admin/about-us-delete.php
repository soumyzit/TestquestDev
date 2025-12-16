<?php
include('include/configure.php');
if(!in_array("15.3.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
if(isset($_GET['aid']))
{
	$about_id=decrypt_string($_GET['aid']);
	$update=mysqli_query($con,"delete from about where about_id = '".$about_id."'");	
	if($update)
	{
		redirect_to("about-us.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>