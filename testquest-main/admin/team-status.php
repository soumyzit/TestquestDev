<?php
include('include/configure.php');
if(!in_array("15.4", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['tid']))
{
	$our_team_id=decrypt_string($_GET['tid']);
	$select=mysqli_query($con,"select * from our_team where our_team_id='$our_team_id'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->our_team_status;
		if($status_var=='1')
		{
			$status_state='0';
		}
		else
		{
			$status_state='1';
		}
		$update=mysqli_query($con,"update our_team set our_team_status='".$status_state."' where our_team_id='".$our_team_id."'");
		if($update)
		{
			redirect_to("team.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>