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
	$select=mysqli_query($con,"select * from packages where packages_id='$packages_id'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->packages_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update packages set packages_status='".$status_state."' where packages_id='".$packages_id."'");
		if($update)
		{
			redirect_to("exam-packages.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>