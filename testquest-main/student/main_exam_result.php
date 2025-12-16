<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header-main-exam.php');
?>


<script src="ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image"></script>

<?php
$message_success="";
$error="";
if(isset($_POST['exam_id']))
{	
	$exam_id=decrypt_string($_POST['exam_id']);
	$center_id=$_SESSION['center_id'];


	$query=mysqli_query($con,"select * from main_exam where exam_id='".$exam_id."' and exam_status=1");
	$row_main_exam=mysqli_fetch_array($query);

	if($row_main_exam['re_exam_day']==0)//0=given exam only one time
	{
		$query_check_status = "select * from main_exam_status where subject_id='".$row_main_exam['subject_id']."' and subject_choose='".$row_main_exam['subject_choose']."' and center_id='".$center_id."' and exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."'";
		$check_exam_status=mysqli_num_rows(mysqli_query($con,$query_check_status));
		if($check_exam_status >=1)
		{	
			$error .=constant('TI_EXAM_RESULT_ERROR_AFTER_DAYS_STATUS');
		}
		else
		{		
		
			$query_main_exam_status = mysqli_query($con,"select max(exam_date) from main_exam_status where center_id='".$center_id."' and exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."'");	
			$result_query_main_exam_status = mysqli_fetch_row($query_main_exam_status);
			$current_date = date('Y-m-d');
			$exam_attemp_date= $result_query_main_exam_status[0];
			
			$days = floor(abs((strtotime($current_date) - strtotime($exam_attemp_date))) / (60 * 60 * 24));
			$re_exam_day=$row_main_exam['re_exam_day'];
			$diff_day_show_your_exam=$row_main_exam['re_exam_day']-$days;

			$query_no_of_attemps_exam = "select max(noofattemps) from main_exam_status where center_id='".$center_id."' and exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."'";

			$result_no_of_attemps_exam = mysqli_query($con,$query_no_of_attemps_exam);
			$row_no_of_attemps_exam = mysqli_fetch_row($result_no_of_attemps_exam);
			$no_of_attemps_exam = $row_no_of_attemps_exam[0]+1;
			if($days >= $re_exam_day)
			{
				$current_time=date("G:i:s");
				
				$query_main_exam=mysqli_fetch_array(mysqli_query($con,"select * from main_exam where exam_id='".$exam_id."'"));
				$query_main_exam_name=mysqli_fetch_array(mysqli_query($con,"select * from main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['student_languages_id']."'"));

				$category_id=$query_main_exam['category_id'];
				$subcategory_id=$query_main_exam['subcategories_id'];
				$subject_choose=$query_main_exam['subject_choose'];
				$subject_id=$query_main_exam['subject_id'];
				$exam_name=$query_main_exam_name['exam_name'];
				$exam_duration=$query_main_exam['exam_duration'];
				$neg_mark_status=$query_main_exam['neg_mark_status'];
				$negative_marks=$query_main_exam['negative_marks'];

			
				$query_main_exam_status=mysqli_query($con,"insert into main_exam_status (category_id, subcategory_id, subject_choose, subject_id, exam_id, center_id, student_id, exam_date, status, noofattemps,exam_finish_time) values('".$category_id."', '".$subcategory_id."', '".$subject_choose."', '".$subject_id."', '".$exam_id."', '".$center_id."', '".$_SESSION['student_id']."', now(), '1', '".$no_of_attemps_exam."','".$current_time."')");
				$last_insert_id_for_main_exam_status=mysqli_insert_id($con);

				$current_date_now=date("Y-m-d");

				$query_select_exam_duration=mysqli_fetch_array(mysqli_query($con,"select * from exam_duration where exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."' and exam_attempt_date='".$current_date_now."' ORDER BY exam_duration_id DESC LIMIT 1"));

				$query=mysqli_query($con,"update exam_duration set finish_exam=1, student_exam_finish_time='".$current_time."' where exam_duration_id='".$query_select_exam_duration['exam_duration_id']."'");

					
				$exam_answer=$_POST;

				$query_palette = mysqli_query($con,"SELECT * from main_exam_to_question where exam_id='".$exam_id."' order by main_exam_to_question_id");												
				while($result=mysqli_fetch_array($query_palette))
				{
					$ans_value="";
					$quistion_id_sub_id=$result['question_id'].'_'.$result['sub_question_id'];
					$total_options=$result['total_options'];
					$answer_type=$result['answer_type'];
					$subjects_id=$result['subjects_id'];
					if($answer_type=='102')
					{		
						for($opt=1; $opt<=6; $opt++)
						{
							$check_box_value='check_'.$result['question_id'].'_'.$result['sub_question_id'].'_'.$opt;
							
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

						if($ans_value_sub==$result['correct_answer'])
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
				
						$query_insert=mysqli_query($con,"insert into main_exam_result (exam_id, student_id, center_id,subjects_id, question_id, sub_question_id, user_answer,correct_answer, result,Marks, exam_given_date, exam_finish_time, main_exam_status_id)values('".$exam_id."', '".$_SESSION['student_id']."', '".$center_id."', '".$subjects_id."', '".$result['question_id']."', '".$result['sub_question_id']."', '".$ans_value_sub."', '".$result['correct_answer']."', '".$result_match."', '".$result['Marks']."', now(),'".$current_time."', '".$last_insert_id_for_main_exam_status."')");
					}
					if($answer_type=='101')
					{
						$radio_box_value='radio_'.$result['question_id'].'_'.$result['sub_question_id'];
						//$ans_value =$exam_answer[$radio_box_value];

						$ans_value = isset($exam_answer[$radio_box_value])? $exam_answer[$radio_box_value]: false;

						if($ans_value==$result['correct_answer'])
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

						$query_insert=mysqli_query($con,"insert into main_exam_result (exam_id, student_id, center_id, subjects_id, question_id, sub_question_id, user_answer, correct_answer, result, Marks, exam_given_date, exam_finish_time, main_exam_status_id) values('".$exam_id."', '".$_SESSION['student_id']."', '".$center_id."','".$subjects_id."', '".$result['question_id']."', '".$result['sub_question_id']."', '".$ans_value."', '".$result['correct_answer']."', '".$result_match."', '".$result['Marks']."', now(), '".$current_time."','".$last_insert_id_for_main_exam_status."')");			
					}		
				}//end while loop


				$query_main_exam_to_question_count=mysqli_query($con,"select main_exam_to_question_id from main_exam_to_question where exam_id ='".$exam_id."'");
				$total_question_in_this_exam=mysqli_num_rows($query_main_exam_to_question_count);// total question


				$query_main_exam_to_question=mysqli_query($con,"select SUM(Marks) AS total_marks from main_exam_to_question where exam_id ='".$exam_id."'");		
				$query_main_exam_to_question_result=mysqli_fetch_array($query_main_exam_to_question);
				$marks_total_in_this_exam=$query_main_exam_to_question_result['total_marks'];//Exam max marks(Total Marks)

				$passing_percentage=$row_main_exam['passing_percentage'];
				$need_passing_score=(($marks_total_in_this_exam*$passing_percentage)/100);//passing sore



				$given_exam_date =date('Y-m-d');

				$query_main_exam_result=mysqli_query($con,"select * from main_exam_result where student_id='".$_SESSION['student_id']."' and exam_id='".$exam_id."' and center_id='".$center_id."' and exam_given_date='".$given_exam_date."' and main_exam_status_id='".$last_insert_id_for_main_exam_status."'");

				while($result_query_main_exam_result=mysqli_fetch_array($query_main_exam_result))
				{
					if($result_query_main_exam_result['result']==0)//worng answer
					{
						$worng_answer[]=$result_query_main_exam_result['result'];
						$worng_answer_marks[]=$result_query_main_exam_result['Marks'];
					}
					if($result_query_main_exam_result['result']==1)//Correct answer
					{
						$correct_answer[]=$result_query_main_exam_result['result'];
						$correct_answer_marks[]=$result_query_main_exam_result['Marks'];
					}
					if($result_query_main_exam_result['result']==2)//No given answer
					{
						$nogiven_answer[]=$result_query_main_exam_result['result'];
						$nogiven_answer_marks[]=$result_query_main_exam_result['Marks'];
					}	
					
				}
				if(!empty($worng_answer))
				{
					$count_wrong_answer=count($worng_answer);
					$sum_of_wrong_answer_marks=array_sum($worng_answer_marks);
				}
				else
				{
					$count_wrong_answer=0;
					$sum_of_wrong_answer_marks=0;
				}

				if(!empty($correct_answer))
				{

					$count_correct_answer=count($correct_answer);
					$sum_of_correct_answer_marks=array_sum($correct_answer_marks);
				}
				else
				{
					$count_correct_answer=0;
					$sum_of_correct_answer_marks=0;
				}

				if(!empty($nogiven_answer))
				{
					$count_nogiven_answer=count($nogiven_answer);
					$sum_of_nogiven_answer_marks=array_sum($nogiven_answer_marks);
				}
				else
				{
					$count_nogiven_answer=0;
					$sum_of_nogiven_answer_marks=0;
				}


				if($row_main_exam['neg_mark_status']==0)
				{
					$user_socre_find=$sum_of_correct_answer_marks;
					$negative_mark=0;
				}
				else
				{
					$negative_marks_substract=$row_main_exam['negative_marks'];
					$count_negative_marks=$count_wrong_answer*$row_main_exam['negative_marks'];
					$user_socre_find=$sum_of_correct_answer_marks-$count_negative_marks;	
					$negative_mark=$row_main_exam['negative_marks'];
				}

				$query_main_exam_status_update=mysqli_query($con,"update main_exam_status set user_score='".$user_socre_find."', passing_score='".$need_passing_score."', total_score='".$marks_total_in_this_exam."',  total_question='".$total_question_in_this_exam."', negative_mark='".$negative_mark."',neg_mark_status='".$neg_mark_status."', wrong_answer='".$count_wrong_answer."', correct_answer='".$count_correct_answer."', nogiven_answer='".$count_nogiven_answer."'  where id='".$last_insert_id_for_main_exam_status."'");
			}
			else
			{
				$error .= constant('TI_EXAM_RESULT_ERROR_AFTER_DAYS').'&nbsp;<strong>'.$diff_day_show_your_exam.'</strong>&nbsp;'.constant('TI_EXAM_RESULT_ERROR_DAY');
			}
		}
	}
	else
	{
		
		$query_main_exam_status = mysqli_query($con,"select max(exam_date) from main_exam_status where center_id='".$center_id."' and exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."'");	
		$result_query_main_exam_status = mysqli_fetch_row($query_main_exam_status);
		$current_date = date('Y-m-d');
		$exam_attemp_date= $result_query_main_exam_status[0];
		
		$days = floor(abs((strtotime($current_date) - strtotime($exam_attemp_date))) / (60 * 60 * 24));
		$re_exam_day=$row_main_exam['re_exam_day'];
		$diff_day_show_your_exam=$row_main_exam['re_exam_day']-$days;

		$query_no_of_attemps_exam = "select max(noofattemps) from main_exam_status where center_id='".$center_id."' and exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."'";

		$result_no_of_attemps_exam = mysqli_query($con,$query_no_of_attemps_exam);
		$row_no_of_attemps_exam = mysqli_fetch_row($result_no_of_attemps_exam);
		$no_of_attemps_exam = $row_no_of_attemps_exam[0]+1;
		if($days >= $re_exam_day)
		{
			$current_time=date("G:i:s");
			
			$query_main_exam=mysqli_fetch_array(mysqli_query($con,"select * from main_exam where exam_id='".$exam_id."'"));
			$query_main_exam_name=mysqli_fetch_array(mysqli_query($con,"select * from main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['student_languages_id']."'"));

			$category_id=$query_main_exam['category_id'];
			$subcategory_id=$query_main_exam['subcategories_id'];
			$subject_choose=$query_main_exam['subject_choose'];
			$subject_id=$query_main_exam['subject_id'];
			$exam_name=$query_main_exam_name['exam_name'];
			$exam_duration=$query_main_exam['exam_duration'];
			$neg_mark_status=$query_main_exam['neg_mark_status'];
			$negative_marks=$query_main_exam['negative_marks'];

		
			$query_main_exam_status=mysqli_query($con,"insert into main_exam_status (category_id, subcategory_id, subject_choose, subject_id, exam_id, center_id, student_id, exam_date, status, noofattemps,exam_finish_time) values('".$category_id."', '".$subcategory_id."', '".$subject_choose."', '".$subject_id."', '".$exam_id."', '".$center_id."', '".$_SESSION['student_id']."', now(), '1', '".$no_of_attemps_exam."','".$current_time."')");
			$last_insert_id_for_main_exam_status=mysqli_insert_id($con);

			$current_date_now=date("Y-m-d");



			$query_select_exam_duration=mysqli_fetch_array(mysqli_query($con,"select * from exam_duration where exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."' and exam_attempt_date='".$current_date_now."' ORDER BY exam_duration_id DESC LIMIT 1"));

		

			$query=mysqli_query($con,"update exam_duration set finish_exam=1, student_exam_finish_time='".$current_time."' where exam_duration_id='".$query_select_exam_duration['exam_duration_id']."'");

				
			$exam_answer=$_POST;

			$query_palette = mysqli_query($con,"SELECT * from main_exam_to_question where exam_id='".$exam_id."' order by main_exam_to_question_id");												
			while($result=mysqli_fetch_array($query_palette))
			{
				$ans_value="";
				$quistion_id_sub_id=$result['question_id'].'_'.$result['sub_question_id'];
				$total_options=$result['total_options'];
				$answer_type=$result['answer_type'];
				$subjects_id=$result['subjects_id'];

				if($answer_type=='102')
				{		
					for($opt=1; $opt<=6; $opt++)
					{
						$check_box_value='check_'.$result['question_id'].'_'.$result['sub_question_id'].'_'.$opt;
						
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

					if($ans_value_sub==$result['correct_answer'])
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
			
					$query_insert=mysqli_query($con,"insert into main_exam_result (exam_id, student_id, center_id, subjects_id, question_id, sub_question_id, user_answer,correct_answer, result,Marks, exam_given_date, exam_finish_time, main_exam_status_id)values('".$exam_id."', '".$_SESSION['student_id']."', '".$center_id."','".$subjects_id."', '".$result['question_id']."', '".$result['sub_question_id']."', '".$ans_value_sub."', '".$result['correct_answer']."', '".$result_match."', '".$result['Marks']."', now(),'".$current_time."', '".$last_insert_id_for_main_exam_status."')");
				}
				if($answer_type=='101')
				{
					$radio_box_value='radio_'.$result['question_id'].'_'.$result['sub_question_id'];
					//$ans_value =$exam_answer[$radio_box_value];

					$ans_value = isset($exam_answer[$radio_box_value])? $exam_answer[$radio_box_value]: false;

					if($ans_value==$result['correct_answer'])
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

					$query_insert=mysqli_query($con,"insert into main_exam_result (exam_id, student_id, center_id, subjects_id, question_id, sub_question_id, user_answer, correct_answer, result, Marks, exam_given_date, exam_finish_time, main_exam_status_id) values('".$exam_id."', '".$_SESSION['student_id']."', '".$center_id."','".$subjects_id."', '".$result['question_id']."', '".$result['sub_question_id']."', '".$ans_value."', '".$result['correct_answer']."', '".$result_match."', '".$result['Marks']."', now(), '".$current_time."','".$last_insert_id_for_main_exam_status."')");			
				}		
			}//end while loop


			$query_main_exam_to_question_count=mysqli_query($con,"select main_exam_to_question_id from main_exam_to_question where exam_id ='".$exam_id."'");
			$total_question_in_this_exam=mysqli_num_rows($query_main_exam_to_question_count);// total question


			$query_main_exam_to_question=mysqli_query($con,"select SUM(Marks) AS total_marks from main_exam_to_question where exam_id ='".$exam_id."'");		
			$query_main_exam_to_question_result=mysqli_fetch_array($query_main_exam_to_question);
			$marks_total_in_this_exam=$query_main_exam_to_question_result['total_marks'];//Exam max marks(Total Marks)

			$passing_percentage=$row_main_exam['passing_percentage'];
			$need_passing_score=(($marks_total_in_this_exam*$passing_percentage)/100);//passing sore



			$given_exam_date =date('Y-m-d');

			$query_main_exam_result=mysqli_query($con,"select * from main_exam_result where student_id='".$_SESSION['student_id']."' and exam_id='".$exam_id."' and center_id='".$center_id."' and exam_given_date='".$given_exam_date."' and main_exam_status_id='".$last_insert_id_for_main_exam_status."'");

			while($result_query_main_exam_result=mysqli_fetch_array($query_main_exam_result))
			{
				if($result_query_main_exam_result['result']==0)//worng answer
				{
					$worng_answer[]=$result_query_main_exam_result['result'];
					$worng_answer_marks[]=$result_query_main_exam_result['Marks'];
				}
				if($result_query_main_exam_result['result']==1)//Correct answer
				{
					$correct_answer[]=$result_query_main_exam_result['result'];
					$correct_answer_marks[]=$result_query_main_exam_result['Marks'];
				}
				if($result_query_main_exam_result['result']==2)//No given answer
				{
					$nogiven_answer[]=$result_query_main_exam_result['result'];
					$nogiven_answer_marks[]=$result_query_main_exam_result['Marks'];
				}	
				
			}
			if(!empty($worng_answer))
			{
				$count_wrong_answer=count($worng_answer);
				$sum_of_wrong_answer_marks=array_sum($worng_answer_marks);
			}
			else
			{
				$count_wrong_answer=0;
				$sum_of_wrong_answer_marks=0;
			}

			if(!empty($correct_answer))
			{

				$count_correct_answer=count($correct_answer);
				$sum_of_correct_answer_marks=array_sum($correct_answer_marks);
			}
			else
			{
				$count_correct_answer=0;
				$sum_of_correct_answer_marks=0;
			}

			if(!empty($nogiven_answer))
			{
				$count_nogiven_answer=count($nogiven_answer);
				$sum_of_nogiven_answer_marks=array_sum($nogiven_answer_marks);
			}
			else
			{
				$count_nogiven_answer=0;
				$sum_of_nogiven_answer_marks=0;
			}


			if($row_main_exam['neg_mark_status']==0)
			{
				$user_socre_find=$sum_of_correct_answer_marks;
				$negative_mark=0;
			}
			else
			{
				$negative_marks_substract=$row_main_exam['negative_marks'];
				$count_negative_marks=$count_wrong_answer*$row_main_exam['negative_marks'];
				$user_socre_find=$sum_of_correct_answer_marks-$count_negative_marks;	
				$negative_mark=$row_main_exam['negative_marks'];
			}


			$query_main_exam_status_update=mysqli_query($con,"update main_exam_status set user_score='".$user_socre_find."', passing_score='".$need_passing_score."', total_score='".$marks_total_in_this_exam."',  total_question='".$total_question_in_this_exam."', negative_mark='".$negative_mark."',neg_mark_status='".$neg_mark_status."', wrong_answer='".$count_wrong_answer."', correct_answer='".$count_correct_answer."', nogiven_answer='".$count_nogiven_answer."'  where id='".$last_insert_id_for_main_exam_status."'");



		}
		else
		{
			$error .= constant('TI_EXAM_RESULT_ERROR_AFTER_DAYS').'&nbsp;<strong>'.$diff_day_show_your_exam.'</strong>&nbsp;'.constant('TI_EXAM_RESULT_ERROR_DAY');
		}
	}
}
else
{

}

########################################################################################################################




?>		
<script src="ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image"></script>
<script type="text/javascript"
src="http://cdn.mathjax.org/mathjax/latest/MathJax.js?config=TeX-AMS-MML_HTMLorMML">
</script>




	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-edit"></i> <?php echo constant('TI_MAIN_HEADING_EXAM_RESULT');?></h3>
				</div>

			</div>
		</div>
	</div>    
        
	<div class="container-fluid padded">
		<div class="box">
		<?php include("message.php");?>
			<div class="box-header">    
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#list" data-toggle="tab"><i class="icon-info-sign"></i><?php echo constant('TI_SUB_HEADING1_EXAM_RESULT');?></a></li>						
				</ul>
			</div>
			<div class="box-content padded">
				<div class="tab-content">
					<div class="tab-pane box active" id="list" valign="top">
<style>
.amit table {
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 1px solid #ddd;
}

.amit table th div {
    border: 0px solid #ddd;
    text-align: center;
    padding: 8px;
	color:#707070;	
	font-size:15px;
}


.amit table td {
    border: 1px solid #ddd;    
}
.amit table table {
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 0px solid #ddd;
}
.amit table table th, td {
    border: none;
    text-align: left;
    padding: 8px;
}

</style>

<?php
if(isset($_POST['exam_id']) and isset($last_insert_id_for_main_exam_status))
{	
			$exam_id=decrypt_string($_POST['exam_id']);
		$center_id=$_SESSION['center_id'];
		$exam_status_id=$last_insert_id_for_main_exam_status;
		$exam_date = date('Y-m-d');

		$query_main_exam_status_result=mysqli_fetch_array(mysqli_query($con,"select * from main_exam_status where exam_id='".$exam_id."' and id='".$exam_status_id."' and exam_date='".$exam_date."' and student_id='".$_SESSION['student_id']."'"));
		$query_main_exam=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam where exam_id='".$exam_id."'"));
		$query_exam_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['student_languages_id']."'"));

	$result_output="";
$result_output.="<script src='ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image'></script><script type='text/javascript'
src='http://cdn.mathjax.org/mathjax/latest/MathJax.js?config=TeX-AMS-MML_HTMLorMML'>
</script>";


	
		$result_output.="<div class='tab-pane box active amit'>";	
		$result_output.="<table cellpadding='0' cellspacing='0' border='0'>";								
			$result_output.="<tbody>";
				$result_output.="<tr>";
					$result_output.="<td>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_EXAM_NAME')."</td>";
					$result_output.="<td>".ucfirst($query_exam_description['exam_name'])."</td>";
				$result_output.="</tr>";
				$result_output.="<tr>";
					$result_output.="<td>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_SUBJECT')."</td>";
					$result_output.="<td>";					
					$subject_name="";
					$subject_id_explode=explode(',',$query_main_exam_status_result['subject_choose']);
					$count_subject_id=count($subject_id_explode);
					for($tab=0; $tab<$count_subject_id; $tab++)
					{
						$query_sub=mysqli_fetch_array(mysqli_query($con,"select subject_name from subjects_description where subjects_id='".$subject_id_explode[$tab]."' and languages_id='".$_SESSION['student_languages_id']."'"));
						$subject_name.= $query_sub['subject_name'].', ';
					}
					$result_output.=substr($subject_name,0,-2);
						
					$result_output.="</td>";
				$result_output.="</tr>";
				$result_output.="<tr>";
					$result_output.="<td>". constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_TOTAL_QUESTIOIN')."</td>";
					$result_output.="<td>".$query_main_exam_status_result['total_question']."</td>";
				$result_output.="</tr>";
				$result_output.="<tr>";
					$result_output.="<td>". constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_TOTAL_MARKS')."</td>";
					$result_output.="<td>". $query_main_exam_status_result['total_score']."</td>";
				$result_output.="</tr>";
				$result_output.="<tr>";
					$result_output.="<td>". constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_USER_SCORE')."</td>";
					$result_output.="<td>".$query_main_exam_status_result['user_score']."</td>";
				$result_output.="</tr>";
				$result_output.="<tr>";
					$result_output.="<td>". constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_PASSING_SCORE')."</td>";
					$result_output.="<td>".$query_main_exam_status_result['passing_score']."</td>";
				$result_output.="</tr>";
				$result_output.="<tr>";
					$result_output.="<td>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NEGATIVE_MARKS')."</td>";
					$result_output.="<td>";
					
					if($query_main_exam_status_result['neg_mark_status']==0)
					{
						
							$result_output.="<i class='icon-remove-circle'></i>";
					}
					if($query_main_exam_status_result['neg_mark_status']==1)
					{
						$result_output.="<i class='icon-ok-circle'></i>&nbsp;&nbsp;Marks:&nbsp;&nbsp;".$query_main_exam_status_result['negative_mark'];
					}
					$result_output.="</td>";
				$result_output.="</tr>";
				$result_output.="<tr>";
					$result_output.="<td>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER')."</td>";
					$result_output.="<td>".$query_main_exam_status_result['correct_answer']."</td>";
				$result_output.="</tr>";
				$result_output.="<tr>";
					$result_output.="<td>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER')."</td>";
					$result_output.="<td>".$query_main_exam_status_result['wrong_answer']."</td>";
				$result_output.="</tr>";
				$result_output.="<tr>";
					$result_output.="<td>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED')."</td>";
					$result_output.="<td>".$query_main_exam_status_result['nogiven_answer']."</td>";
				$result_output.="</tr>";			
				
			$result_output.="</tbody>";
		$result_output.="</table>";
		$result_output.="</div>";
		






$result_output.="<div class='amit'>";
$result_output.="<table cellpadding='0' cellspacing='0' border='0'>";
	$result_output.="<thead>";
		$result_output.="<tr>";
			$result_output.="<th><div>".constant('TI_TABLE_HEADING_VIEWQUESTION_NO')."</div></th>";			
			$result_output.="<th><div>". constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION')."</div></th>";
		$result_output.="</tr>";
	$result_output.="</thead>";
	$result_output.="<tbody>";
		$query_main_exam_result=mysqli_query($con,"select * from main_exam_result where exam_id='".$exam_id."' and main_exam_status_id='".$exam_status_id."' and exam_given_date='".$exam_date."' and student_id='".$_SESSION['student_id']."' order by question_id,sub_question_id");
		$q=1;
		while($main_exam_result=mysqli_fetch_array($query_main_exam_result))
		{
			$query_question_result=mysqli_fetch_array(mysqli_query($con,"select * from question where question_id='".$main_exam_result['question_id']."'"));			
			$query_question_description=mysqli_fetch_array(mysqli_query($con,"select * from question_description where question_id='".$main_exam_result['question_id']."' and languages_id='".$_SESSION['student_languages_id']."'"));
			$query_question_audio_video_paragraph_result=mysqli_fetch_array(mysqli_query($con,"select * from question_audio_video_paragraph where question_id='".$main_exam_result['question_id']."' and languages_id='".$_SESSION['student_languages_id']."' and sub_question_id='".$main_exam_result['sub_question_id']."'"));

			$result_output.="<tr>";
				$result_output.="<td Valign='top'>".$q."</td>";
				$result_output.="<td Valign='top'>";
					$result_output.="<table border='0'>";				
					if($query_question_result['answer_type']=='101')// single Answer
					{
						if($query_question_result['question_type']=='501')// 501=paragraph
						{							
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH')."</td>";
							$result_output.="<td style='text-align:justify'>".$query_question_description['main_question']."</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION')."</td>";
							$result_output.="<td>".$query_question_audio_video_paragraph_result['sub_question']."</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION')."</td>";
							$result_output.="<td>";
								$result_output.="<table>";
									$result_output.="<tr>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_NO')."</td>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER')."</td>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CORRECT')."</td>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CHOICES')."</td>";
									$result_output.="</tr>";
									for ($jj = 1, $kk = $query_question_result['total_options']; $jj <= $kk; $jj++)
									{
										$result_output.="<tr>";
											$result_output.="<td>". $jj."</td>";
											$result_output.="<td>";											 
												if($main_exam_result['user_answer']==$jj)
												{
													//$result_output.="<i class='icon-dot-circle-o'></i>";

													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";

												}
												else
												{
													//$result_output.="<i class='icon-circle-blank'></i>";

													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";

												}									
											$result_output.="</td>";
											$result_output.="<td>";
												
												if($main_exam_result['correct_answer']==$jj)
												{
													//$result_output.="<i class='icon-dot-circle-o'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-circle-blank'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
												}
												
											$result_output.="</td>";
											$result_output.="<td>";
											$options='options_'.$jj;
											$result_output.= $query_question_audio_video_paragraph_result[$options];
											$result_output.="</td>";
										$result_output.="</tr>";
										}
										$result_output.="<tr>";
											$result_output.="<td colspan='4'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;"; 
												
											if($main_exam_result['result']==0)
											{
												$result_output.="<span style='color:red'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER')."</span>";
											}
											if($main_exam_result['result']==1)
											{
												$result_output.= "<span style='color:Green'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER')."</span>";
											}
											if($main_exam_result['result']==2)
											{
												$result_output.= "<span style='color:orange'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER')."</span>";
											}
											
											
											$result_output.="</td>";
										$result_output.="</tr>";
								$result_output.="</table>";
							$result_output.="</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
							$result_output.="<td>".$query_question_audio_video_paragraph_result['Marks']."</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
							$result_output.="<td>". $query_question_audio_video_paragraph_result['explanation']."</td>";
						$result_output.="</tr>";

						}
						if($query_question_result['question_type']=='502')// 502=video
						{
							
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH')."</td>";
							$result_output.="<td style='text-align:justify'>";						
								$result_output.="<img src='".$query_general_setting['g_url']."/student/img/video-org.png'>";							
							$result_output.="</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION')."</td>";
							$result_output.="<td>".$query_question_audio_video_paragraph_result['sub_question']."</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION')."</td>";
							$result_output.="<td>";
								$result_output.="<table>";
									$result_output.="<tr>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_NO')."</td>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER')."</td>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CORRECT')."</td>";
										$result_output.="<td>". constant('TI_TABLE_QUESTION_CHOICES_CHOICES')."</td>";
									$result_output.="</tr>";								
										for ($jj = 1, $kk = $query_question_result['total_options']; $jj <= $kk; $jj++)
										{							
										$result_output.="<tr>";
											$result_output.="<td>".$jj."</td>";
											$result_output.="<td>";										
												
												if($main_exam_result['user_answer']==$jj)
												{
													//$result_output.="<i class='icon-dot-circle-o'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-circle-blank'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
												}										
											$result_output.="</td>";
											$result_output.="<td>";
												
												if($main_exam_result['correct_answer']==$jj)
												{
													//$result_output.="<i class='icon-dot-circle-o'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-circle-blank'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
												}
											
											$result_output.="</td>";
											$result_output.="<td>";										
												$options='options_'.$jj;
												$result_output.=$query_question_audio_video_paragraph_result[$options];
											$result_output.="</td>";
										$result_output.="</tr>";
										} 
										$result_output.="<tr>";
											$result_output.="<td colspan='4'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;";											
											if($main_exam_result['result']==0)
											{
												$result_output.="<span style='color:red'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER')."</span>";
											}
											if($main_exam_result['result']==1)
											{
												$result_output.="<span style='color:Green'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER')."</span>";
											}
											if($main_exam_result['result']==2)
											{
												$result_output.="<span style='color:orange'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER')."</span>";
											}
											
											
											$result_output.="</td>";
										$result_output.="</tr>";
								$result_output.="</table>";
							$result_output.="</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
							$result_output.="<td>".$query_question_audio_video_paragraph_result['Marks']."</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
							$result_output.="<td>". $query_question_audio_video_paragraph_result['explanation']."</td>";
						$result_output.="</tr>";					

						}
						if($query_question_result['question_type']=='503')// 503=audio
						{					
						$result_output.="<tr>";
							$result_output.="<td>". constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH')."</td>";
							$result_output.="<td style='text-align:justify'>";					
								$result_output.="<img src='".$query_general_setting['g_url']."/student/img/audio-org.png'>";

							$result_output.="</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION')."</td>";
							$result_output.="<td>". $query_question_audio_video_paragraph_result['sub_question']."</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION')."</td>";
							$result_output.="<td>";
								$result_output.="<table>";
									$result_output.="<tr>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_NO')."</td>";
										$result_output.="<td>". constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER')."</td>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CORRECT')."</td>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CHOICES')."</td>";
									$result_output.="</tr>";
										for ($jj = 1, $kk = $query_question_result['total_options']; $jj <= $kk; $jj++)
										{				
										
										$result_output.="<tr>";
											$result_output.="<td>".$jj."</td>";
											$result_output.="<td>";										
												if($main_exam_result['user_answer']==$jj)
												{
													//$result_output.="<i class='icon-dot-circle-o'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-circle-blank'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
												}		
												
											$result_output.="</td>";
											$result_output.="<td>";
												
												if($main_exam_result['correct_answer']==$jj)
												{
													//$result_output.="<i class='icon-dot-circle-o'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-circle-blank'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
												}
												
											$result_output.="</td>";
											$result_output.="<td>";
											
												$options='options_'.$jj;
												$result_output.=$query_question_audio_video_paragraph_result[$options];
											$result_output.="</td>";
										$result_output.="</tr>";
										 }
										$result_output.="<tr>";
											$result_output.="<td colspan='4'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;";											
											if($main_exam_result['result']==0)
											{
												$result_output.="<span style='color:red'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER')."</span>";
											}
											if($main_exam_result['result']==1)
											{
												$result_output.="<span style='color:Green'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER')."</span>";
											}
											if($main_exam_result['result']==2)
											{
												$result_output.="<span style='color:orange'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER')."</span>";
											}								
											$result_output.="</td>";
										$result_output.="</tr>";
								$result_output.="</table>";
							$result_output.="</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
							$result_output.="<td>".$query_question_audio_video_paragraph_result['Marks']."</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
							$result_output.="<td>".$query_question_audio_video_paragraph_result['explanation']."</td>";
						$result_output.="</tr>";					

						}
						if($query_question_result['question_type']=='504')// 504=multi answer
						{
						}
						if($query_question_result['question_type']=='505')// 505=single answer
						{

						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION')."</td>";
							$result_output.="<td style='text-align:justify'>".$query_question_description['main_question']."</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION')."</td>";
							$result_output.="<td>";
								$result_output.="<table>";
									$result_output.="<tr>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_NO')."</td>";
										$result_output.="<td>". constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER')."</td>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CORRECT')."</td>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CHOICES')."</td>";
									$result_output.="</tr>";
									for ($j = 1, $k = $query_question_result['total_options']; $j <= $k; $j++)
									{	
										$result_output.="<tr>";
											$result_output.="<td>".$j."</td>";
											$result_output.="<td>";					if($main_exam_result['user_answer']==$j)
											{
												//$result_output.="<i class='icon-dot-circle-o'></i>";
												$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
											}
											else
											{
												//$result_output.="<i class='icon-circle-blank'></i>";
												$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
											}
											$result_output.="</td>";
											$result_output.="<td>";											
											if($main_exam_result['correct_answer']==$j)
											{
												//$result_output.="<i class='icon-dot-circle-o'></i>";
												$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
											}
											else
											{
												//$result_output.="<i class='icon-circle-blank'></i>";
												$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
											}
											$result_output.="</td>";
											$result_output.="<td>";
											$options='options_'.$j;
											$result_output.= $query_question_audio_video_paragraph_result[$options];
											$result_output.="</td>";
										$result_output.="</tr>";
									}
									$result_output.="<tr>";
										$result_output.="<td colspan='4'>". constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;";
										if($main_exam_result['result']==0)
										{
											$result_output.="<span style='color:red'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER')."</span>";
										}
										if($main_exam_result['result']==1)
										{
											$result_output.="<span style='color:Green'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER')."</span>";
										}
										if($main_exam_result['result']==2)
										{
											$result_output.="<span style='color:orange'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER')."</span>";
										}
										$result_output.="</td>";
									$result_output.="</tr>";
								$result_output.="</table>";
							$result_output.="</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
							$result_output.="<td>".$query_question_audio_video_paragraph_result['Marks']."</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
							$result_output.="<td>".$query_question_audio_video_paragraph_result['explanation']."</td>";
						$result_output.="</tr>"; 
						}
						if($query_question_result['question_type']=='507')// 507=fill in the blanks 
						{
							$result_output.="<tr>";
								$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION')."</td>";
								$result_output.="<td style='text-align:justify'>".$query_question_description['main_question']."</td>";
							$result_output.="</tr>";
							$result_output.="<tr>";
								$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION')."</td>";
								$result_output.="<td>";
									$result_output.="<table>";
									$result_output.="<tr>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_NO')."</td>";
										$result_output.="<td>". constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER')."</td>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CORRECT')."</td>";
										$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CHOICES')."</td>";
									$result_output.="</tr>";									
									for ($j = 1, $k = $query_question_result['total_options']; $j <= $k; $j++)
									{								
										
										$result_output.="<tr>";
											$result_output.="<td>".$j."</td>";
											$result_output.="<td>";										
												
												if($main_exam_result['user_answer']==$j)
												{
													//$result_output.="<i class='icon-dot-circle-o'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-circle-blank'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
												}
											
											$result_output.="</td>";
											$result_output.="<td>";											
												if($main_exam_result['correct_answer']==$j)
												{
													//$result_output.="<i class='icon-dot-circle-o'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-circle-blank'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
												}
												
											$result_output.="</td>";
											$result_output.="<td>";
											
												$options='options_'.$j;
												$result_output.= $query_question_audio_video_paragraph_result[$options];
											$result_output.="</td>";
											$result_output.="</tr>";
										}
										$result_output.="<tr>";
											$result_output.="<td colspan='4'>". constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;";
												
											if($main_exam_result['result']==0)
											{
												$result_output.="<span style='color:red'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER')."</span>";
											}
											if($main_exam_result['result']==1)
											{
												$result_output.="<span style='color:Green'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER')."</span>";
											}
											if($main_exam_result['result']==2)
											{
												$result_output.="<span style='color:orange'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER')."</span>";
											}											
											
											$result_output.="</td>";
										$result_output.="</tr>";
									$result_output.="</table>";
								$result_output.="</td>";
							$result_output.="</tr>";
							$result_output.="<tr>";
							$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
							$result_output.="<td>".$query_question_audio_video_paragraph_result['Marks']."</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
							$result_output.="<td>".$query_question_audio_video_paragraph_result['explanation']."</td>";
						$result_output.="</tr>";
						}
					}
					if($query_question_result['answer_type']=='102')// Multi Answer
					{
						if($query_question_result['question_type']=='501')// 501=paragraph
						{
							
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH')."</td>";
							$result_output.="<td style='text-align:justify'>".$query_question_description['main_question'];			
							$result_output.="</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>". constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION')."</td>";
							$result_output.="<td>". $query_question_audio_video_paragraph_result['sub_question']."</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>". constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION')."</td>";
							$result_output.="<td>";
								$result_output.="<table>";
								$result_output.="<tr>";
									$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_NO')."</td>";
									$result_output.="<td>". constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER')."</td>";
									$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CORRECT')."</td>";
									$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CHOICES')."</td>";
								$result_output.="</tr>";										
									$correct_answer_explode=explode(",",$main_exam_result['correct_answer']);
									$student_answer_explode=explode(",",$main_exam_result['user_answer']);
									for ($sb = 1, $sbr = $query_question_result['total_options']; $sb <= $sbr; $sb++)
									{ 									
										$result_output.="<tr>";
											$result_output.="<td>".$sb."</td>";
											$result_output.="<td>";											
												if(in_array($sb,$student_answer_explode))
												{
													//$result_output.="<i class='icon-check'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";

												}
												else
												{
													//$result_output.="<i class='icon-check-empty'></i>";


													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-empty.png'>";
												}								
											$result_output.="</td>";
											$result_output.="<td>";
												
												if(in_array($sb,$correct_answer_explode))
												{
													//$result_output.="<i class='icon-check'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-check-empty'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-empty.png'>";
												}											
												
											$result_output.="</td>";
											$result_output.="<td>";
											
												$options='options_'.$sb;
												$result_output.=$query_question_audio_video_paragraph_result[$options];	
											
											$result_output.="</td>";
										$result_output.="</tr>";
									
									}
									
									$result_output.="<tr>";
									$result_output.="<td colspan='4'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;";										
									if($main_exam_result['result']==0)
									{
										$result_output.="<span style='color:red'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER')."</span>";
									}
									if($main_exam_result['result']==1)
									{
										$result_output.="<span style='olor:Green'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER')."</span>";
									}
									if($main_exam_result['result']==2)
									{
										$result_output.="<span style='color:orange'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER')."</span>";
									}
									
									$result_output.="</td>";
									$result_output.="</tr>";
								$result_output.="</table>";
							$result_output.="</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
						$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
						$result_output.="<td>".$query_question_audio_video_paragraph_result['Marks']."</td>";
					$result_output.="</tr>";
					$result_output.="<tr>";
						$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
						$result_output.="<td>".$query_question_audio_video_paragraph_result['explanation']."</td>";
					$result_output.="</tr>";						

						}
						if($query_question_result['question_type']=='502')// 502=video
						{
							
					
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH')."</td>";
							$result_output.="<td style='text-align:justify'>";						
								$result_output.="<img src='".$query_general_setting['g_url']."/student/img/video-org.png'>";
							$result_output.="</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>". constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION')."</td>";
							$result_output.="<td>". $query_question_audio_video_paragraph_result['sub_question']."</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION')."</td>";
							$result_output.="<td>";
								$result_output.="<table>";
								$result_output.="<tr>";
									$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_NO')."</td>";
									$result_output.="<td>". constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER')."</td>";
									$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CORRECT')."</td>";
									$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CHOICES')."</td>";
								$result_output.="</tr>";									
									$correct_answer_explode=explode(",",$main_exam_result['correct_answer']);
									$student_answer_explode=explode(",",$main_exam_result['user_answer']);
									for ($sb = 1, $sbr = $query_question_result['total_options']; $sb <= $sbr; $sb++)
									{									
										$result_output.="<tr>";
											$result_output.="<td>".$sb."</td>";
											$result_output.="<td>";
												
												if(in_array($sb,$student_answer_explode))
												{
													//$result_output.="<i class='icon-check'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-check-empty'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-empty.png'>";
												}
												
												
											$result_output.="</td>";
											$result_output.="<td>";												
												if(in_array($sb,$correct_answer_explode))
												{
													//$result_output.="<i class='icon-check'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-check-empty'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-empty.png'>";
												}
												
												
											$result_output.="</td>";
											$result_output.="<td>";
											
												$options='options_'.$sb;
												$result_output.=$query_question_audio_video_paragraph_result[$options];	
											
											$result_output.="</td>";
										$result_output.="</tr>";
									
									}
									
									$result_output.="<tr><td colspan='4'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;";
										
									if($main_exam_result['result']==0)
									{
										$result_output.="<span style='color:red'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER')."</span>";
									}
									if($main_exam_result['result']==1)
									{
										$result_output.="<span style='color:Green'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER')."</span>";
									}
									if($main_exam_result['result']==2)
									{
										$result_output.="<span style='color:orange'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER')."</span>";
									}								
									
									$result_output.="</td>";
									$result_output.="</tr>";
								$result_output.="</table>";
							$result_output.="</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
						$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
						$result_output.="<td>".$query_question_audio_video_paragraph_result['Marks']."</td>";
					$result_output.="</tr>";
					$result_output.="<tr>";
						$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
						$result_output.="<td>".$query_question_audio_video_paragraph_result['explanation']."</td>";
					$result_output.="</tr>";				

						}
						if($query_question_result['question_type']=='503')// 503=audio
						{
							
						$result_output.="<tr>";
							$result_output.="<td>". constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH')."</td>";
							$result_output.="<td style='text-align:justify'>";							
								$result_output.="<img src='".$query_general_setting['g_url']."/student/img/audio-org.png'>";
							$result_output.="</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>". constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION')."</td>";
							$result_output.="<td>". $query_question_audio_video_paragraph_result['sub_question']."</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION')."</td>";
							$result_output.="<td>";
								$result_output.="<table>";
								$result_output.="<tr>";
									$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_NO')."</td>";
									$result_output.="<td>". constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER')."</td>";
									$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CORRECT')."</td>";
									$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CHOICES')."</td>";
								$result_output.="</tr>";
										
									$correct_answer_explode=explode(",",$main_exam_result['correct_answer']);
									$student_answer_explode=explode(",",$main_exam_result['user_answer']);
									for ($sb = 1, $sbr = $query_question_result['total_options']; $sb <= $sbr; $sb++)
									{
									
										$result_output.="<tr>";
											$result_output.="<td>".$sb."</td>";
											$result_output.="<td>";
											
												if(in_array($sb,$student_answer_explode))
												{
													//$result_output.="<i class='icon-check'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-check-empty'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-empty.png'>";
												}
												
												
											$result_output.="</td>";
											$result_output.="<td>";
												
												if(in_array($sb,$correct_answer_explode))
												{
													//$result_output.="<i class='icon-check'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-check-empty'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-empty.png'>";
												}
												
												
											$result_output.="</td>";
											$result_output.="<td>";
											
												$options='options_'.$sb;
												$result_output.=$query_question_audio_video_paragraph_result[$options];	
											
											$result_output.="</td>";
										$result_output.="</tr>";
									
									}
									
									$result_output.="<tr><td colspan='4'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;";
										
									if($main_exam_result['result']==0)
									{
										$result_output.="<span style='color:red'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER')."</span>";
									}
									if($main_exam_result['result']==1)
									{
										$result_output.="<span style='color:Green'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER')."</span>";
									}
									if($main_exam_result['result']==2)
									{
										$result_output.="<span style='color:orange'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER')."</span>";
									}
									
									$result_output.="</td>";
									$result_output.="</tr>";
								$result_output.="</table>";
							$result_output.="</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
						$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
						$result_output.="<td>".$query_question_audio_video_paragraph_result['Marks']."</td>";
					$result_output.="</tr>";
					$result_output.="<tr>";
						$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
						$result_output.="<td>".$query_question_audio_video_paragraph_result['explanation']."</td>";
					$result_output.="</tr>";					

						}
						if($query_question_result['question_type']=='504')// 504=multi answer
						{
							
						$result_output.="<tr>";
							$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH')."</td>";
							$result_output.="<td style='text-align:justify'>";							
								$result_output.=$query_question_description['main_question'];									
							$result_output.="</td>";
						$result_output.="</tr>";
						
						$result_output.="<tr>";
							$result_output.="<td>". constant('TI_TABLE_HEADING_VIEWQUESTION_SUB_OPTION')."</td>";
							$result_output.="<td>";
								$result_output.="<table>";
								$result_output.="<tr>";
									$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_NO')."</td>";
									$result_output.="<td>". constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER')."</td>";
									$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CORRECT')."</td>";
									$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CHOICES')."</td>";
								$result_output.="</tr>";
										
									$correct_answer_explode=explode(",",$main_exam_result['correct_answer']);
									$student_answer_explode=explode(",",$main_exam_result['user_answer']);
									for ($sb = 1, $sbr = $query_question_result['total_options']; $sb <= $sbr; $sb++)
									{
									
										$result_output.="<tr>";
											$result_output.="<td>".$sb."</td>";
											$result_output.="<td>";												
												if(in_array($sb,$student_answer_explode))
												{
													//$result_output.="<i class='icon-check'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-check-empty'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-empty.png'>";
												}
												
												
											$result_output.="</td>";
											$result_output.="<td>";
												
												if(in_array($sb,$correct_answer_explode))
												{
													//$result_output.="<i class='icon-check'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
												}
												else
												{
													//$result_output.="<i class='icon-check-empty'></i>";
													$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-empty.png'>";
												}									
												
											$result_output.="</td>";
											$result_output.="<td>";
											
												$options='options_'.$sb;
												$result_output.=$query_question_audio_video_paragraph_result[$options];	
											
											$result_output.="</td>";
										$result_output.="</tr>";
									
									}
									
									$result_output.="<tr>";
									$result_output.="<td colspan='4'>". constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;"; 
										
									if($main_exam_result['result']==0)
									{
										$result_output.="<span style='color:red'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_WRONG_ANSWER')."</span>";
									}
									if($main_exam_result['result']==1)
									{
										$result_output.="<span style='color:Green'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_CORRECT_ANSWER')."</span>";
									}
									if($main_exam_result['result']==2)
									{
										$result_output.="<span style='color:orange'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER')."</span>";
									}
									
									
									$result_output.="</td>";
								$result_output.="</tr>";
								$result_output.="</table>";
							$result_output.="</td>";
						$result_output.="</tr>";
						$result_output.="<tr>";
						$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
						$result_output.="<td>".$query_question_audio_video_paragraph_result['Marks']."</td>";
					$result_output.="</tr>";
					$result_output.="<tr>";
						$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
						$result_output.="<td>".$query_question_audio_video_paragraph_result['explanation']."</td>";
					$result_output.="</tr>";				
						

						}
						if($query_question_result['question_type']=='505')// 505=single answer
						{
						}
						if($query_question_result['question_type']=='507')// 507=fill in the blanks 
						{
						}
					}				
					$result_output.="</table>";				
				$result_output.="</td>";
			$result_output.="</tr>";		
			$q++;
		}		
		$result_output.="</tbody>";
	$result_output.="</table>";				
$result_output.="</div>";

	if($row_main_exam['after_exam_show_result']==0 and $row_main_exam['result_show_on_mail']==0)
	{
		echo constant("TI_MAIN_EXAM_RESULT_MESSAGE_SUBMITTED_SUCCESSFULLY");
	}
		
	if($row_main_exam['after_exam_show_result']==1 and $row_main_exam['result_show_on_mail']==0)
	{
		echo $result_output;
	}
	if($row_main_exam['after_exam_show_result']==0 and $row_main_exam['result_show_on_mail']==1)
	{
		require 'PHPMailerAutoload.php';
		$g_smtp_host_name=$query_general_setting['g_smtp_host_name'];
		$g_smtp_user_name=$query_general_setting['g_smtp_user_name'];
		$g_smtp_password=$query_general_setting['g_smtp_password'];
		$g_smtp_port=$query_general_setting['g_smtp_port'];
		$g_smtp_secure=$query_general_setting['g_smtp_secure'];
		$g_smtp_from_mail=$query_general_setting['g_smtp_from_mail'];
		$g_enable_smtp_authentication=$query_general_setting['g_enable_smtp_authentication'];

		$query="select * from student where student_id='".$_SESSION['student_id']."'";
		$result_set = mysqli_query($con,$query);
		$found_user = mysqli_fetch_array($result_set);

		$to =$_SESSION['student_email_address'];
		$subject="Exan result from ".$query_general_setting['g_organization'];
		$mail = new PHPMailer;
		//$mail->SMTPDebug = 3;                               // Enable verbose debug output

		$mail->isSMTP();                                      // Set mailer to use SMTP
		$mail->Host = $g_smtp_host_name;  // Specify main and backup SMTP servers
		$mail->SMTPAuth = $g_enable_smtp_authentication;                               // Enable SMTP authentication
		$mail->Username = $g_smtp_user_name;                 // SMTP username
		$mail->Password = $g_smtp_password;                           // SMTP password
		$mail->SMTPSecure = $g_smtp_secure;                           // Enable TLS encryption, `ssl` also accepted
		$mail->Port = $g_smtp_port;                                    // TCP port to connect to

		$mail->setFrom($g_smtp_from_mail, 'Mail for '.$query_general_setting['g_organization']);
		$mail->addAddress($to, 'Ti online examination system');     // Add a recipient
		//$mail->addAddress('ellen@example.com');               // Name is optional
		$mail->addReplyTo($mail1, 'Information');
		//$mail->addCC('cc@example.com');
		//$mail->addBCC('bcc@example.com');

		//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
		//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
		$mail->isHTML(true);                                  // Set email format to HTML

		$mail->Subject = $subject;

			
$result_output.="<style>
.amit table {
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 1px solid #ddd;
}

.amit table th div {
    border: 0px solid #ddd;
    text-align: center;
    padding: 8px;
	color:#707070;	
	font-size:15px;
}


.amit table td {
    border: 1px solid #ddd;    
}
.amit table table {
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 0px solid #ddd;
}
.amit table table th, td {
    border: none;
    text-align: left;
    padding: 8px;
}

</style>";





		$mail->Body    = 'Hi,<br/><br/>'.$result_output;			
		if($mail->send())
		{
			 echo constant("TI_MAIN_EXAM_RESULT_MESSAGE_SUBMITTED_SUCCESSFULLY");			
		} 
		else
		{
			echo constant("TI_MAIN_EXAM_RESULT_MESSAGE_SUBMITTED_SUCCESSFULLY_ERROR_IN_MAIL");
		}
	}



	if($row_main_exam['result_show_on_mail']==1 and $row_main_exam['after_exam_show_result']==1)
	{

		echo $result_output;

		require 'PHPMailerAutoload.php';
		$g_smtp_host_name=$query_general_setting['g_smtp_host_name'];
		$g_smtp_user_name=$query_general_setting['g_smtp_user_name'];
		$g_smtp_password=$query_general_setting['g_smtp_password'];
		$g_smtp_port=$query_general_setting['g_smtp_port'];
		$g_smtp_secure=$query_general_setting['g_smtp_secure'];
		$g_smtp_from_mail=$query_general_setting['g_smtp_from_mail'];
		$g_enable_smtp_authentication=$query_general_setting['g_enable_smtp_authentication'];

		$query="select * from student where student_id='".$_SESSION['student_id']."'";
		$result_set = mysqli_query($con,$query);
		$found_user = mysqli_fetch_array($result_set);

		$to =$_SESSION['student_email_address'];
		$subject="Exan result from ".$query_general_setting['g_organization'];
		$mail = new PHPMailer;
		//$mail->SMTPDebug = 3;                               // Enable verbose debug output

		$mail->isSMTP();                                      // Set mailer to use SMTP
		$mail->Host = $g_smtp_host_name;  // Specify main and backup SMTP servers
		$mail->SMTPAuth = $g_enable_smtp_authentication;                               // Enable SMTP authentication
		$mail->Username = $g_smtp_user_name;                 // SMTP username
		$mail->Password = $g_smtp_password;                           // SMTP password
		$mail->SMTPSecure = $g_smtp_secure;                           // Enable TLS encryption, `ssl` also accepted
		$mail->Port = $g_smtp_port;                                    // TCP port to connect to

		$mail->setFrom($g_smtp_from_mail, 'Mail for '.$query_general_setting['g_organization']);
		$mail->addAddress($to, 'Ti online examination system');     // Add a recipient
		//$mail->addAddress('ellen@example.com');               // Name is optional
		$mail->addReplyTo($mail1, 'Information');
		//$mail->addCC('cc@example.com');
		//$mail->addBCC('bcc@example.com');

		//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
		//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
		$mail->isHTML(true);                                  // Set email format to HTML
$result_output.="<style>
.amit table {
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 1px solid #ddd;
}

.amit table th div {
    border: 0px solid #ddd;
    text-align: center;
    padding: 8px;
	color:#707070;	
	font-size:15px;
}


.amit table td {
    border: 1px solid #ddd;    
}
.amit table table {
    border-collapse: collapse;
    border-spacing: 0;
    width: 100%;
    border: 0px solid #ddd;
}
.amit table table th, td {
    border: none;
    text-align: left;
    padding: 8px;
}

</style>";
		$mail->Subject = $subject;
		$mail->Body    = 'Hi,<br/><br/>'.$result_output;			
		if($mail->send())
		{
			  echo constant("TI_MAIN_EXAM_RESULT_MESSAGE_SUBMITTED_SUCCESSFULLY");			
		} 
		else
		{
			echo constant("TI_MAIN_EXAM_RESULT_MESSAGE_SUBMITTED_SUCCESSFULLY_ERROR_IN_MAIL");
		}
	}


	
}
else
{
	echo constant("TI_MAIN_EXAM_RESULT_WINDOW_CLOSED_AUTO");
	?>
		<script type="text/javascript">
			function closeWindow() {
			setTimeout(function() {
			window.close();
			}, 4000);
			}

			window.onload = closeWindow();
		</script>
	<?php
	
}
?>
					</div>						
				</div>
			</div>
		</div>           
	</div>       
		 <?php include("copyright.php");?>     
</div>

</body> 
</html>