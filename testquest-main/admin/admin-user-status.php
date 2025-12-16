<?php
include('include/configure.php');
if(!in_array("16.4", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['aid']))
{
	$admin_id=decrypt_string($_GET['aid']);
	$select=mysqli_query($con,"select * from admin where admin_id='$admin_id'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->admin_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update admin set admin_status='$status_state' where admin_id='$admin_id' ");
		if($update)
		{
			redirect_to("admin-user.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>