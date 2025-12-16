<?php
include('include/configure.php');
if(!in_array("14.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
if(isset($_GET['adid']))
{
	$advs_id=decrypt_string($_GET['adid']);
	$query=mysqli_query($con,"delete from advertisements where advs_id='$advs_id'");
	if($query)
	{
		redirect_to("advertisement.php?acid=".$_GET['acid']);
	}
	else
	{
		mysqli_error($con);
	}
}
?>