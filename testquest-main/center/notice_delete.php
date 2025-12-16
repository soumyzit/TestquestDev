<?php
include('include/configure.php');

if(isset($_GET['notice_id']))
{
	$notice_id=$_GET['notice_id'];
	$query=mysqli_query($con,"delete from noticecenter where center_id='".$_SESSION['center_id']."' AND notice_id='".$notice_id."'");
	if($query)
	{
		 redirect_to("noticetoadmin.php");
	}
	else
	{
		mysqli_error($con);
	}
}
?>