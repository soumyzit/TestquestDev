<?php
include('include/configure.php');
if(!in_array("9", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['cid']))
{
	$center_id=decrypt_string($_GET['cid']);
	$select=mysqli_query($con,"select * from center where center_id='$center_id'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update center set status='$status_state' where center_id='$center_id' ");
		if($update)
		{
			redirect_to("center.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>