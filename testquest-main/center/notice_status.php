<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['notice_id']))
{
	$notice_id=decrypt_string($_GET['notice_id']);
	$select=mysqli_query($con,"select * from notice where notice_id='$notice_id'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->notice_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update notice set notice_status='$status_state' where notice_id='$notice_id' ");
		if($update)
		{
			redirect_to("notice.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>