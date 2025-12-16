<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['question_type_id']))
{
	$question_type_id=decrypt_string($_GET['question_type_id']);
	$select=mysqli_query($con,"select * from question_type where question_type_id='".$question_type_id."'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->question_type_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update question_type set question_type_status='".$status_state."' where question_type_id='".$question_type_id."'");
		if($update)
		{
			redirect_to("questiontype.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>