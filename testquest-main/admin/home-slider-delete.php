<?php
include('include/configure.php');
if(!in_array("15.2.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
if(isset($_GET['sid']))
{
	$slider_id=decrypt_string($_GET['sid']);
	$update=mysqli_query($con,"delete from image_slider where slider_id = '".$slider_id."'");	
	if($update)
	{
		redirect_to("home-slider.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>