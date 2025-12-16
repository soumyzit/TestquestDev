<?php
include('include/configure.php');
if(!in_array("15.2.7", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['nid']))
{
	$newslatter_id=decrypt_string($_GET['nid']);
	
	$update=mysqli_query($con,"delete from news_letter_subscribe where newslatter_id = '".$newslatter_id."'");

	if($update)
	{
		redirect_to("newsletter-subscribers.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>