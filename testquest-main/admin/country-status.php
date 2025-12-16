<?php
include('include/configure.php');
if(!in_array("18.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['cid']))
{
	$country_id=decrypt_string($_GET['cid']);
	$select=mysqli_query($con,"select * from country where country_id='$country_id'");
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
		$update=mysqli_query($con,"update country set status='".$status_state."' where country_id='".$country_id."'");
		if($update)
		{
			redirect_to("country.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>