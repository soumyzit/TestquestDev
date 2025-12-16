<?php
include('include/configure.php');
if(!in_array("12", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
if(isset($_GET['nid']))
{
	$notice_id=decrypt_string($_GET['nid']);	
	$update=mysqli_query($con,"delete from noti, noticedep using notice noti, notice_description noticedep where noti.notice_id = '".$notice_id."' and noti.notice_id=noticedep.notice_id");

	$update1=mysqli_query($con,"DELETE FROM noticestudent where notice_id='".$notice_id."'");
	$update2=mysqli_query($con,"DELETE FROM noticecenter where notice_id='".$notice_id."'");
	if($update)
	{
		redirect_to("notice.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>