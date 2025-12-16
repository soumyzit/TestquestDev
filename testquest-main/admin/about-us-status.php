<?php
include('include/configure.php');
if(!in_array("15.3.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['aid']))
{
	$about_id=decrypt_string($_GET['aid']);
	$select=mysqli_query($con,"select * from about where about_id='".$about_id."'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->about_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update about set about_status='".$status_state."' where about_id='".$about_id."'");
		if($update)
		{
			redirect_to("about-us.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>