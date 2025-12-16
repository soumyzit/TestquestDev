<?php
include('include/configure.php');
if(!in_array("8", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['pid']))
{
	$packages_id=decrypt_string($_GET['pid']);
	
	$update=mysqli_query($con,"delete from pack, packdep using packages pack, packages_description packdep where pack.packages_id = '".$packages_id."' and pack.packages_id=packdep.packages_id");

	if($update)
	{
		redirect_to("exam-packages.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>