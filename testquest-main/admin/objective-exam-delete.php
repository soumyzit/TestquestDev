<?php
include('include/configure.php');
if(!in_array("6.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['eid']))
{
	$exam_id=decrypt_string($_GET['eid']);	
	$update=mysqli_query($con,"delete from exammain, examdep using main_exam exammain, main_exam_description examdep where exammain.exam_id = '".$exam_id."' and exammain.exam_id=examdep.exam_id");

	$query_delect_main_exam_tab=mysqli_query($con,"delete from main_exam_tab where exam_id = '".$exam_id."'");
	$query_delect_main_exam_to_question=mysqli_query($con,"delete from main_exam_to_question where exam_id = '".$exam_id."'");


	if($update)
	{
		redirect_to("objective-exam.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>