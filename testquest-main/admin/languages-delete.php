<?php
include('include/configure.php');
if(!in_array("16.7", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['lid']))
{
	$languages_id=decrypt_string($_GET['lid']);
	$update=mysqli_query($con,"DELETE FROM languages where languages_id='$languages_id'");
	if($update)
	{
		redirect_to("languages.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>