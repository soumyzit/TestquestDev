<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['exam_id'])&& isset($_GET['token']))
{
	$exam_id= decrypt_string($_GET['exam_id']);
	$token=$_GET['token'];

	$query_update=mysqli_query($con,"update descriptiv_main_exam_status set on_exam_spend_time_by_children=now() where exam_id='".$exam_id."' and token='".$token."' and student_id='".$_SESSION['student_id']."'");
}
?>