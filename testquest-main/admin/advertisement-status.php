<?php
include('include/configure.php');
if(!in_array("14.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['adid']))
{
	$advs_id=decrypt_string($_GET['adid']);
	$select=mysqli_query($con,"select * from advertisements where advs_id='$advs_id'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->ads_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update advertisements set ads_status='$status_state' where advs_id='$advs_id' ");
		if($update)
		{
			redirect_to("advertisement.php?acid=".$_GET['acid']);
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>