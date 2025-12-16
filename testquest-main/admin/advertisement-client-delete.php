<?php
include('include/configure.php');
if(!in_array("14.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
if(isset($_GET['acid']))
{
	$ac_id=decrypt_string($_GET['acid']);
	$query=mysqli_query($con,"delete from advertisement_client where ac_id='$ac_id'");
	if($query)
	{
		redirect_to("advertisement-client.php");
	}
	else
	{
		mysqli_error($con);
	}
}
?>