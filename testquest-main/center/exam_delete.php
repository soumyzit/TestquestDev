<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['exam_id']))
{
	$exam_id=decrypt_string($_GET['exam_id']);	
	$update=mysqli_query($con,"delete from exammain, examdep using practice_exam exammain, practice_exam_description examdep where exammain.exam_id = '".$exam_id."' and exammain.exam_id=examdep.exam_id");

	$query_delect_main_exam_tab=mysqli_query($con,"delete from practice_exam_tab where exam_id = '".$exam_id."'");
	$query_delect_main_exam_to_question=mysqli_query($con,"delete from practice_exam_to_question where exam_id = '".$exam_id."'");


	if($update)
	{
		redirect_to("exam.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>