<?php
include('include/configure.php');
if(!in_array("18.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['zid']))
{
	echo $zone_id=decrypt_string($_GET['zid']);	
	$update=mysqli_query($con,"delete from zone where zone_id = '".$zone_id."'");
	if($update)
	{
		redirect_to("zone.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>