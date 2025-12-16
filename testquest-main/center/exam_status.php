<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['exam_id']))
{
	$exam_id=decrypt_string($_GET['exam_id']);
	$select=mysqli_query($con,"select * from practice_exam where exam_id='$exam_id'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->exam_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update practice_exam set exam_status='".$status_state."' where exam_id='".$exam_id."'");
		if($update)
		{
			redirect_to("exam.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>