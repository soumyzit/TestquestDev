<?php
include('include/configure.php');
if(!in_array("15.2.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
if(isset($_GET['fid']))
{
	$f_id=decrypt_string($_GET['fid']);
	$update=mysqli_query($con,"delete from feacture where f_id = '".$f_id."'");	
	if($update)
	{
		redirect_to("feacture.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>