<?php
include('include/configure.php');
if(!in_array("3", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['sid']))
{
	$subjects_id=decrypt_string($_GET['sid']);
	$select=mysqli_query($con,"select * from subjects where subjects_id='".$subjects_id."'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->subjects_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update subjects set subjects_status='$status_state' where subjects_id='".$subjects_id."'");
		if($update)
		{
			redirect_to("subject.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>