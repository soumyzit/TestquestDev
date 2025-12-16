<?php
include('include/configure.php');
if(!in_array("15.5.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['bid']))
{
	$post_id=decrypt_string($_GET['bid']);
	$select=mysqli_query($con,"select * from posts where post_id='$post_id'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->post_status;
		if($status_var=='Draft')
		{
			$status_state='Publish';
		}
		else
		{
			$status_state='Draft';
		}
		$update=mysqli_query($con,"update posts set post_status='".$status_state."' where post_id='".$post_id."'");
		if($update)
		{
			redirect_to("blog.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>