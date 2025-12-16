<?php
include('include/configure.php');
if(!in_array("15.3.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
if(isset($_GET['ssid']))
{
	$story_id=decrypt_string($_GET['ssid']);
	$update=mysqli_query($con,"delete from about_story where story_id = '".$story_id."'");	
	if($update)
	{
		redirect_to("short-story.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>