<?php
include('include/configure.php');
include('login_check.php');

if(isset($_GET['qid']) and isset($_GET['sid']))
{
	$question_id=decrypt_string($_GET['qid']);
	$select=mysqli_query($con,"select * from descriptive_question where question_id='".$question_id."'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->question_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update descriptive_question set question_status='".$status_state."' where question_id='".$question_id."'");
		if($update)
		{
			redirect_to("subjective-questions-view.php?sid=".$_GET['sid']);			
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>
