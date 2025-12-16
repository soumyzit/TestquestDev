<?php
include('include/configure.php');
if(!in_array("6.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['eid']))
{
	$exam_id=decrypt_string($_GET['eid']);
	$select=mysqli_query($con,"select * from descriptive_main_exam where exam_id='$exam_id'");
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
		$update=mysqli_query($con,"update descriptive_main_exam set exam_status='".$status_state."' where exam_id='".$exam_id."'");
		if($update)
		{
			redirect_to("subjective-exam.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>