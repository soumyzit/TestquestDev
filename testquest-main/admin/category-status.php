<?php
include('include/configure.php');
if(!in_array("2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['cid']))
{
	$categories_id=decrypt_string($_GET['cid']);
	$select=mysqli_query($con,"select * from catigories where categories_id='$categories_id'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->categories_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update catigories set categories_status='".$status_state."' where categories_id='".$categories_id."'");
		if($update)
		{
			redirect_to("categories.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>