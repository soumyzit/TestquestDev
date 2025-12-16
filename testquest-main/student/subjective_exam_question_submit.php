<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['exam_id']))
{
	$token=$_GET['token'];
	$exam_id=decrypt_string($_GET['exam_id']);
	$exam_start_time=date("H:i:s");	
	$quesData=explode('_', $_GET['id']);	
	$question_id=$quesData['0'];
	$exam_answer=$_POST;
	$descriptive_box_value='Answer_descriptive_'.$question_id;
	$ans_value = isset($exam_answer[$descriptive_box_value])? $exam_answer[$descriptive_box_value]: exit;

	$token_status = "select * from descriptiv_main_exam_status where exam_id='".$exam_id."' and token='".$token."' and student_id='".$_SESSION['student_id']."'";
	$check_token_status=mysqli_num_rows(mysqli_query($con,$token_status));
	if($check_token_status ==1)
	{	
		$query_main_exam_status = mysqli_fetch_array(mysqli_query($con,"select id from descriptiv_main_exam_status where exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."' and token='".$token."'"));		
		$last_insert_id_for_main_exam_status=$query_main_exam_status['id'];
	}
	else
	{

	}
	
	if(!empty($quesData))
	{
		$query_result_descriptiv_main_exam = mysqli_fetch_array( mysqli_query($con,"select * from descriptive_main_exam where exam_id='".$exam_id."'"));

		$query_main_exam_result=mysqli_query($con, "select * from descriptive_main_exam_result where token='".$token."' and student_id='".$_SESSION['student_id']."' and exam_id='".$exam_id."' and question_id='".$question_id."'");
		if(mysqli_num_rows($query_main_exam_result)==1)
		{
			$query_update=mysqli_query($con,"update descriptive_main_exam_result set user_answer='".htmlspecialchars($ans_value, ENT_QUOTES)."', where token='".$token."' and student_id='".$_SESSION['student_id']."' and exam_id='".$exam_id."' and question_id='".$question_id."'");
		}
		else
		{
			$query_insert=mysqli_query($con,"insert into descriptive_main_exam_result (exam_id, student_id, center_id, subjects_id, question_id, user_answer, obtain_marks,  student_language_id, exam_given_date, main_exam_status_id, token, remarks ) values('".$exam_id."', '".$_SESSION['student_id']."','".$_SESSION['center_id']."', '".$query_result_descriptiv_main_exam['subject_choose']."', '".$question_id."', '".htmlspecialchars($ans_value, ENT_QUOTES)."', '0.00', '".$_SESSION['student_languages_id']."', now(),     '".$last_insert_id_for_main_exam_status."', '".$token."','')");
		}
	}


	exit;

}