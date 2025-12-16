<?php
include('include/configure.php');
if(!in_array("18.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['cid']))
{
	$country_id=decrypt_string($_GET['cid']);
	
	$update=mysqli_query($con,"delete from country where country_id='".$country_id."'");

	if($update)
	{
		redirect_to("country.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>