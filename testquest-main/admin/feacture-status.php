<?php
include('include/configure.php');
if(!in_array("15.2.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['fid']))
{
	$f_id=decrypt_string($_GET['fid']);
	$select=mysqli_query($con,"select * from feacture where f_id='".$f_id."'");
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
		$update=mysqli_query($con,"update feacture set status='".$status_state."' where f_id='".$f_id."'");
		if($update)
		{
			redirect_to("feacture.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>