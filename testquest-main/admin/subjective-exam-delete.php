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
	$update=mysqli_query($con,"delete from descriptive_main_exam where exam_id = '".$exam_id."'");
	$query_delect_main_exam_to_question=mysqli_query($con,"delete from descriptive_main_exam_description where exam_id = '".$exam_id."'");
	if($update)
	{
		redirect_to("subjective-exam.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>