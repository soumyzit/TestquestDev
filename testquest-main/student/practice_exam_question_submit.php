<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['exam_id']))
{
	$token=$_GET['token'];
	$exam_id=decrypt_string($_GET['exam_id']);
	$exam_start_time=date("H:i:s");	
	$quesData=explode('_', $_GET['id']);


	$token_status = "select * from practice_exam_status where exam_id='".$exam_id."' and token='".$token."' and student_id='".$_SESSION['student_id']."' and center_id='".$_SESSION['center_id']."'";
	$check_token_status=mysqli_num_rows(mysqli_query($con,$token_status));
	if($check_token_status ==1)
	{	
		$query_main_exam_status = mysqli_fetch_array(mysqli_query($con,"select id from practice_exam_status where exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."' and token='".$token."' and center_id='".$_SESSION['center_id']."'"));		
		$last_insert_id_for_main_exam_status=$query_main_exam_status['id'];

	}
	else
	{	
		$Query_main_exam = mysqli_fetch_array(mysqli_query($con,"select * from practice_exam where exam_id='".$exam_id."' and exam_status='1'"));

		$min='+'.$Query_main_exam['exam_duration'].' minutes';
		$current_date_time= date("Y-m-d H:i:s");
		$exam_finish_time=date("Y-m-d H:i:s", strtotime($min));
		$exam_finish_time_duplicate=date("M d, Y H:i:s", strtotime($exam_finish_time));

		$query_main_exam_to_question_count=mysqli_query($con,"select main_exam_to_question_id from practice_exam_to_question where exam_id ='".$exam_id."'");
		$total_question_in_this_exam=mysqli_num_rows($query_main_exam_to_question_count);// total question
		

		$query_main_exam_to_question=mysqli_query($con,"select SUM(Marks) AS total_marks from practice_exam_to_question where exam_id ='".$exam_id."'");		
		$query_main_exam_to_question_result=mysqli_fetch_array($query_main_exam_to_question);
		$marks_total_in_this_exam=$query_main_exam_to_question_result['total_marks'];//Exam max marks(Total Marks)

		$passing_percentage=$Query_main_exam['passing_percentage'];
		$need_passing_score=(($marks_total_in_this_exam*$passing_percentage)/100);//passing sore

		$query_no_of_attemps_exam = "select max(noofattemps) from practice_exam_status where  exam_id='".$exam_id."' and children_id='".$_SESSION['children_id']."'";
		$result_no_of_attemps_exam = mysqli_query($con,$query_no_of_attemps_exam);

		$row_no_of_attemps_exam = mysqli_fetch_row($result_no_of_attemps_exam);
		$no_of_attemps_exam = $row_no_of_attemps_exam[0]+1;	
	}
	
	if(!empty($quesData))
	{
		$question_id=$quesData['0'];
		$subquestion_id=$quesData['1'];
		$exam_answer=$_POST;
		$query_main_exam_to_question =mysqli_fetch_array( mysqli_query($con,"SELECT * from practice_exam_to_question where exam_id='".$exam_id."' and question_id='".$question_id."' and sub_question_id='".$subquestion_id."'"));
		$answer_type=$query_main_exam_to_question['answer_type'];
		$ans_value="";
		if($answer_type=='101')
		{	
			$radio_box_value='radio_'.$question_id.'_'.$subquestion_id;
			$ans_value = isset($exam_answer[$radio_box_value])? $exam_answer[$radio_box_value]: false;
			if($ans_value==$query_main_exam_to_question['correct_answer'])
			{
				$result_match=1;
			}
			elseif($ans_value=="")
			{
				$result_match=2;
			}
			else
			{
				$result_match=0;
			}

			$query_main_exam_result=mysqli_query($con, "select * from practice_exam_result where token='".$token."' and student_id='".$_SESSION['student_id']."' and exam_id='".$exam_id."' and question_id='".$question_id."' and sub_question_id='".$subquestion_id."'");
			if(mysqli_num_rows($query_main_exam_result)==1)
			{
				$query_update=mysqli_query($con,"update practice_exam_result set user_answer='".$ans_value."', result='".$result_match."' where token='".$token."' and student_id='".$_SESSION['student_id']."' and exam_id='".$exam_id."' and question_id='".$question_id."' and sub_question_id='".$subquestion_id."'");
			}
			else
			{

				$query_insert=mysqli_query($con,"insert into practice_exam_result (exam_id, student_id, center_id, subjects_id, question_id, sub_question_id, user_answer, correct_answer, result, Marks, exam_given_date,  practice_exam_status_id, token ) values('".$exam_id."', '".$_SESSION['student_id']."','".$_SESSION['center_id']."', '".$query_main_exam_to_question['subjects_id']."',  '".$question_id."', '".$subquestion_id."', '".$ans_value."', '".$query_main_exam_to_question['correct_answer']."', '".$result_match."', '".$query_main_exam_to_question['Marks']."', now(), '".$last_insert_id_for_main_exam_status."', '".$token."')");
			}
		}
		if($answer_type=='102')
		{
			for($opt=1; $opt<=6; $opt++)
			{
				$check_box_value='check_'.$question_id.'_'.$subquestion_id.'_'.$opt;
				if(isset($exam_answer[$check_box_value]))
				{
					$ans_value.=$exam_answer[$check_box_value].',';
				}
				else
				{
					$ans_value.=',';
				}					
			}
			$ans_value_sub=substr($ans_value,0,-1);
			if($ans_value_sub==$query_main_exam_to_question['correct_answer'])
			{
				$result_match=1;
			}
			elseif($ans_value_sub==",,,,,")
			{
				$result_match=2;
			}
			else
			{
				$result_match=0;
			}
			$query_main_exam_result=mysqli_query($con, "select * from practice_exam_result where token='".$token."' and student_id='".$_SESSION['student_id']."' and exam_id='".$exam_id."' and question_id='".$question_id."' and sub_question_id='".$subquestion_id."'");
			if(mysqli_num_rows($query_main_exam_result)==1)
			{
				$query_update=mysqli_query($con,"update practice_exam_result set user_answer='".$ans_value_sub."', result='".$result_match."' where token='".$token."' and student_id='".$_SESSION['student_id']."' and exam_id='".$exam_id."' and question_id='".$question_id."' and sub_question_id='".$subquestion_id."'");
			}
			else
			{
				$query_insert=mysqli_query($con,"insert into practice_exam_result (exam_id, student_id, center_id, subjects_id,  question_id, sub_question_id, user_answer, correct_answer, result, Marks, exam_given_date,  practice_exam_status_id, token ) values('".$exam_id."', '".$_SESSION['student_id']."', '".$_SESSION['center_id']."', '".$query_main_exam_to_question['subjects_id']."', '".$question_id."', '".$subquestion_id."', '".$ans_value_sub."', '".$query_main_exam_to_question['correct_answer']."', '".$result_match."', '".$query_main_exam_to_question['Marks']."', now(), '".$last_insert_id_for_main_exam_status."', '".$token."')");
			}
		}
	}
}
?>