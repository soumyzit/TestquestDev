<?php
include('include/configure.php');
if(!in_array("18.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
if(isset($_GET['zid']))
{
	$zone_id=decrypt_string($_GET['zid']);
	$select=mysqli_query($con,"select * from zone where zone_id='".$zone_id."'");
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
		$update=mysqli_query($con,"update zone set status='$status_state' where zone_id='".$zone_id."'");
		if($update)
		{
			redirect_to("zone.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>