<?php
include('include/configure.php');
if(!in_array("15.3.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['ssid']))
{
	$story_id=decrypt_string($_GET['ssid']);
	$select=mysqli_query($con,"select * from about_story where story_id='".$story_id."'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->story_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update about_story set story_status='".$status_state."' where story_id='".$story_id."'");
		if($update)
		{
			redirect_to("short-story.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>