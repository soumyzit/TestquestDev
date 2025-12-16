<?php
include('include/configure.php');
if(!in_array("15.2.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['sid']))
{
	$slider_id=decrypt_string($_GET['sid']);
	$select=mysqli_query($con,"select * from image_slider where slider_id='".$slider_id."'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->slider_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update image_slider set slider_status='".$status_state."' where slider_id='".$slider_id."'");
		if($update)
		{
			redirect_to("home-slider.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>