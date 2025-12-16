<?php
include('include/configure.php');
if(!in_array("16.5", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['sid']))
{
	$social_id=decrypt_string($_GET['sid']);
	$select=mysqli_query($con,"select * from social_icon where social_id='$social_id'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->social_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update social_icon set social_status='$status_state' where social_id='$social_id' ");
		if($update)
		{
			redirect_to("social-icon.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>