<?php
include('include/configure.php');
if(!in_array("10", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['fid']))
{
	$faculty_id=decrypt_string($_GET['fid']);
	$select=mysqli_query($con,"select * from faculty where faculty_id='$faculty_id'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->faculty_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update faculty set faculty_status='$status_state' where faculty_id='$faculty_id' ");
		if($update)
		{
			redirect_to("faculty.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>