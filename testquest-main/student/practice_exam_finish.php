<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header-main-exam.php');
?><script src="ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image"></script>

<?php
$message_success="";
$error="";
if(isset($_GET['exam_id']) and isset($_GET['token']))
{	
	$exam_id=decrypt_string($_GET['exam_id']);
	$token=$_GET['token'];
	$GetTokenExam=$_GET['token'];
	$exam_finish_time_by_children= date("Y-m-d H:i:s");

	$query_main_exam_status=mysqli_query($con,"select * from practice_exam_status where exam_id='".$exam_id."' and token='".$GetTokenExam."' and student_id='".$_SESSION['student_id']."'");
	$result_main_exam_status=mysqli_fetch_array($query_main_exam_status);
	if($result_main_exam_status['exam_finish_time_by_children']=='1978-07-31 00:00:00' and $result_main_exam_status['status']==1)//0=given exam only one time
	{	
		if($result_main_exam_status['neg_mark_status']==0)
		{
			$query_main_exam_result=mysqli_query($con,"select * from practice_exam_result where student_id='".$_SESSION['student_id']."' and exam_id='".$exam_id."' and token='".$GetTokenExam."'");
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
				
		
			$query_main_exam_status_update=mysqli_query($con,"update practice_exam_status set status='2', user_score='".$sum_of_correct_answer_marks."', wrong_answer='".$count_wrong_answer."', correct_answer='".$count_correct_answer."', nogiven_answer='".$count_nogiven_answer."',exam_finish_time_by_children='".$exam_finish_time_by_children."'  where exam_id='".$exam_id."' and token='".$GetTokenExam."' and student_id='".$_SESSION['student_id']."'");
		}
		else
		{
			$query_main_exam_result=mysqli_query($con,"select * from practice_exam_result where student_id='".$_SESSION['student_id']."' and exam_id='".$exam_id."' and token='".$GetTokenExam."'");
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

			$negative_marks_substract=$result_main_exam_status['negative_mark'];//marks 1
			$count_negative_marks=$count_wrong_answer*$negative_marks_substract;
			$user_socre_find=$sum_of_correct_answer_marks-$count_negative_marks;	

			
			$query_main_exam_status_update=mysqli_query($con,"update practice_exam_status set status='2', user_score='".$user_socre_find."', wrong_answer='".$count_wrong_answer."', correct_answer='".$count_correct_answer."', nogiven_answer='".$count_nogiven_answer."',exam_finish_time_by_children='".$exam_finish_time_by_children."'  where exam_id='".$exam_id."' and token='".$GetTokenExam."' and student_id='".$_SESSION['student_id']."'");


			
		}
	}
	else
	{
		$error.=constant("TI_EXAM_FINISH_ERROR_1");
	}
}
else
{
	$error.=constant("TI_EXAM_FINISH_ERROR_2");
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
					<h3 class="title"><i class="icon-edit"></i> <?php echo constant('TI_MAIN_HEADING_PRATICE_EXAM_RESULT_HISTORY');?></h3>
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
						<a href="#list" data-toggle="tab"><i class="icon-info-sign"></i><?php echo constant('TI_MAIN_EXAM_SUB_HEADING1');?></a></li>						
				</ul>
			</div>
			<div class="box-content padded">
				<div class="tab-content">
					<div class="tab-pane box active" id="list" valign="top">


<?php
$query_main_exam_status=mysqli_query($con,"select * from practice_exam_status where exam_id='".$exam_id."' and token='".$GetTokenExam."' and student_id='".$_SESSION['student_id']."'");
$result_main_exam_status=mysqli_fetch_array($query_main_exam_status);



if($result_main_exam_status['exam_finish_time_by_children']==$exam_finish_time_by_children and $result_main_exam_status['status']==2)//0=given exam only one time
{	

	$query_main_exam_status_result=mysqli_fetch_array(mysqli_query($con,"select * from practice_exam_status where exam_id='".$exam_id."' and token='".$GetTokenExam."' and student_id='".$_SESSION['student_id']."'"));

$query_exam_subject=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM catigories_description where categories_id='".$query_main_exam_status_result['category_id']."' and languages_id='".$_SESSION['student_languages_id']."'"));

$query_main_exam=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM practice_exam where exam_id='".$exam_id."'"));

$query_exam_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM practice_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['student_languages_id']."'"));

$result_output="";
	$result_output.="<div class='tab-pane box active amit'>";
		$result_output.="<table cellpadding='0' cellspacing='0' border='0'>";								
			$result_output.="<tbody>";
				$result_output.="<tr>";
					$result_output.="<td>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_EXAM_NAME')."</td>";
					$result_output.="<td>".$query_exam_description['exam_name']."</td>";
				$result_output.="</tr>";
				$result_output.="<tr>";
					$result_output.="<td>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_SUBJECT')."</td>";
					$result_output.="<td>";
						$topic_name="";
						$topic_id_explode=explode(',',$query_main_exam_status_result['subject_choose']);
						$count_topic_id=count($topic_id_explode);
						for($tab=0; $tab<$count_topic_id; $tab++)
						{

							$query_topic=mysqli_fetch_array(mysqli_query($con,"select subject_name from subjects_description where subjects_id='".$topic_id_explode[$tab]."' and languages_id='".$_SESSION['student_languages_id']."'"));
							$topic_name.= $query_topic['subject_name'].', ';
						}
						$result_output.= substr($topic_name,0,-2);
						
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
						$result_output.="<i class='icon-ok-circle'></i>&nbsp;&nbsp;".constant('TI_EXAM_RESULT_HISTORY_MARKS_NEGATIVE').":&nbsp;&nbsp;".$query_main_exam_status_result['negative_mark'];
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
					$result_output.="<td>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ANSWER')."</td>";
					$result_output.="<td>".$query_main_exam_status_result['nogiven_answer']."</td>";
				$result_output.="</tr>";
				$result_output.="<tr>";
					$result_output.="<td>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED')."</td>";
					$result_output.="<td>";
						$result_output.=$query_main_exam_status_result['total_question']-($query_main_exam_status_result['nogiven_answer']+$query_main_exam_status_result['wrong_answer']+$query_main_exam_status_result['correct_answer']);
					$result_output.="</td>";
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
	
		$q=1;		
		$main_exam_to_question=mysqli_query($con,"select * from practice_exam_to_question where exam_id='".$exam_id."'  order by main_exam_to_question_id");
		while($main_exam_to_question_result=mysqli_fetch_array($main_exam_to_question))
		{				
			$query_main_exam_result=mysqli_query($con,"select * from practice_exam_result where exam_id='".$exam_id."' and token='".$GetTokenExam."' and student_id='".$_SESSION['student_id']."' and question_id='".$main_exam_to_question_result['question_id']."' and sub_question_id='".$main_exam_to_question_result['sub_question_id']."'");
			$main_exam_result=mysqli_fetch_array($query_main_exam_result);

			$query_question_result=mysqli_fetch_array(mysqli_query($con,"select * from question where question_id='".$main_exam_to_question_result['question_id']."'"));
			
			$query_question_description=mysqli_fetch_array(mysqli_query($con,"select * from question_description where question_id='".$main_exam_to_question_result['question_id']."' and languages_id='".$_SESSION['student_languages_id']."'"));

			$query_question_audio_video_paragraph_result=mysqli_fetch_array(mysqli_query($con,"select * from question_audio_video_paragraph where question_id='".$main_exam_to_question_result['question_id']."' and languages_id='".$_SESSION['student_languages_id']."' and sub_question_id='".$main_exam_to_question_result['sub_question_id']."'"));
			$result_output.="<tr>";
				$result_output.="<td Valign='top'>".$q."</td>";
				$result_output.="<td Valign='top'>";
					$result_output.="<table border='0'>";
					if($main_exam_to_question_result['answer_type']=='101')// single Answer
					{
						if($main_exam_to_question_result['question_type']=='501')// 501=paragraph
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
$result_output.="<td>". constant('TI_TABLE_QUESTION_CHOICES_CHOICES')."</td>";
$result_output.="</tr>";
for ($jj = 1, $kk = $query_question_result['total_options']; $jj <= $kk; $jj++)
{
$result_output.="<tr>";
$result_output.="<td>".$jj."</td>";
$result_output.="<td>";

$SingleAnswer=!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:'0';
if($SingleAnswer==$jj)
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
}
else
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
}
$result_output.="</td>";
$result_output.="<td>";

if($query_question_audio_video_paragraph_result['correct_answer']==$jj)
{
	$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
}
else
{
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
$result_output.="<td colspan='4'>". constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;";


$userAnswerQuestionId=!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:'';

if($main_exam_to_question_result['question_id']==$userAnswerQuestionId)
{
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
}
else
{
$result_output.="<span style='color:blue'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED')."</span>";
}

$result_output.="</td>";
$result_output.="</tr>";
$result_output.="</table>";
$result_output.="</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['Marks']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['explanation']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL')."</td>";
$result_output.="<td>".$query_question_result['difficulty_level']."</td>";
$result_output.="</tr>";

				


						}
						if($main_exam_to_question_result['question_type']=='502')// 502=video
						{
							
$result_output.="<tr>";
$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH')."</td>";
$result_output.="<td style='text-align:justify'>";
$result_output.="<img src='img/video-org.png' >";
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
$SingleAnswer=!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:'0';									
if($SingleAnswer==$jj)
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
}
else
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
}


$result_output.="</td>";
$result_output.="<td>";
if($query_question_audio_video_paragraph_result['correct_answer']==$jj)
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
}
else
{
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
$result_output.="<td colspan='4'>". constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;";

$userAnswerQuestionId=!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:'';
if($main_exam_to_question_result['question_id']==$userAnswerQuestionId)
{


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
}
else
{
$result_output.="<span style='color:blue'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED')."</span>";
}

$result_output.="</td>";
$result_output.="</tr>";
$result_output.="</table>";
$result_output.="</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['Marks']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['explanation']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL')."</td>";
$result_output.="<td>".$query_question_result['difficulty_level']."</td>";
$result_output.="</tr>";

					

						}
						if($main_exam_to_question_result['question_type']=='503')// 503=audio
						{
							
	
$result_output.="<tr>";
$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH')."</td>";
$result_output.="<td style='text-align:justify'><img src='img/audio-org.png'>
</td>";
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
$result_output.="<td>". $jj ."</td>";
$result_output.="<td>";	
$SingleAnswer=!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:'0';									
if($SingleAnswer==$jj)
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
}
else
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
}

$result_output.="</td>";
$result_output.="<td>";

if($query_question_audio_video_paragraph_result['correct_answer']==$jj)
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
}
else
{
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
$result_output.="<td colspan='4'>". constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;";

$userAnswerQuestionId=!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:'';
if($main_exam_to_question_result['question_id']==$userAnswerQuestionId)
{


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
}
else
{
$result_output.="<span style='color:blue'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED')."</span>";
}

$result_output.="</td>";
$result_output.="</tr>";
$result_output.="</table>";
$result_output.="</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['Marks']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['explanation']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL')."</td>";
$result_output.="<td>".$query_question_result['difficulty_level']."</td>";
$result_output.="</tr>";

						}
						if($main_exam_to_question_result['question_type']=='504')// 504=multi answer
						{


						}
						if($main_exam_to_question_result['question_type']=='505')// 505=single answer
						{
							

$result_output.="<tr>";
$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_QUESTION')."</td>";
$result_output.="<td style='text-align:justify'>". $query_question_description['main_question']."</td>";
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
for ($j = 1, $k = $query_question_result['total_options']; $j <= $k; $j++)
{								

$result_output.="<tr>";
$result_output.="<td>". $j."</td>";
$result_output.="<td>";	
$SingleAnswer=!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:'0';
if($SingleAnswer==$j)
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
}
else
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
}
$result_output.="</td>";
$result_output.="<td>";						

if($query_question_audio_video_paragraph_result['correct_answer']==$j)
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
}
else
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
}
$result_output.="</td>";
$result_output.="<td>";

$options='options_'.$j;
$result_output.=$query_question_audio_video_paragraph_result[$options];
$result_output.="</td>";
$result_output.="</tr>";
}
$result_output.="<tr>";
$result_output.="<td colspan='4'>". constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;";


$userAnswerQuestionId=!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:'';
if($main_exam_to_question_result['question_id']==$userAnswerQuestionId)
{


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
}
else
{
$result_output.="<span style='color:blue'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED')."</span>";
}


$result_output.="</td>";
$result_output.="</tr>";
$result_output.="</table>";
$result_output.="</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['Marks']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['explanation']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL')."</td>";
$result_output.="<td>".$query_question_result['difficulty_level']."</td>";
$result_output.="</tr>";


					

						}
						if($main_exam_to_question_result['question_type']=='507')// 507=fill in the blanks 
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
$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_YOUR_ANSWER')."</td>";
$result_output.="<td>".constant('TI_TABLE_QUESTION_CHOICES_CORRECT')."</td>";
$result_output.="<td>". constant('TI_TABLE_QUESTION_CHOICES_CHOICES')."</td>";
$result_output.="</tr>";

for ($j = 1, $k = $query_question_result['total_options']; $j <= $k; $j++)
{								

$result_output.="<tr>";
$result_output.="<td>". $j."</td>";
$result_output.="<td>";
	
$SingleAnswer=!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:'0';									
if($SingleAnswer==$j)
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
}
else
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
}
$result_output.="</td>";
$result_output.="<td>";						


if($query_question_audio_video_paragraph_result['correct_answer']==$j)
{
	$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-fill.png'>";
}
else
{
	$result_output.="<img src='".$query_general_setting['g_url']."/student/img/radio-button-empty.png'>";
}
$result_output.="</td>";
$result_output.="<td>";

$options='options_'.$j;
$result_output.=$query_question_audio_video_paragraph_result[$options];
$result_output.="</td>";
$result_output.="</tr>";
} 
$result_output.="<tr>";
$result_output.="<td colspan='4'>". constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_STATUS').":&nbsp;";


$userAnswerQuestionId=!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:'';
if($main_exam_to_question_result['question_id']==$userAnswerQuestionId)
{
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
}
else
{
	$result_output.="<span style='color:blue'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED')."</span>";
}


$result_output.="</td>";
$result_output.="</tr>";
$result_output.="</table>";
$result_output.="</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['Marks']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['explanation']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL')."</td>";
$result_output.="<td>".$query_question_result['difficulty_level']."</td>";
$result_output.="</tr>";


				


						}
					}
					if($main_exam_to_question_result['answer_type']=='102')// Multi Answer
					{
						if($main_exam_to_question_result['question_type']=='501')// 501=paragraph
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
$result_output.="<td>". constant('TI_TABLE_QUESTION_CHOICES_CHOICES')."</td>";
$result_output.="</tr>";

$correct_answer_explode=explode(",",$query_question_audio_video_paragraph_result['correct_answer']);
$UserMultiAnswer=!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:'';
$student_answer_explode=explode(",",$UserMultiAnswer);
for ($sb = 1, $sbr = $query_question_result['total_options']; $sb <= $sbr; $sb++)
{

$result_output.="<tr>";
$result_output.="<td>".$sb."</td>";
$result_output.="<td>";
if(in_array($sb,$student_answer_explode))
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
}
else
{
	$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-empty.png'>";
}
$result_output.="</td>";
$result_output.="<td>";
if(in_array($sb,$correct_answer_explode))
{
	$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
}
else
{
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

$userAnswerQuestionId=!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:'';
if($main_exam_to_question_result['question_id']==$userAnswerQuestionId)
{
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
}
else
{
$result_output.="<span style='color:blue'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED')."</span>";
}


$result_output.="</td>";
$result_output.="</tr>";
$result_output.="</table>";
$result_output.="</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['Marks']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['explanation']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL')."</td>";
$result_output.="<td>".$query_question_result['difficulty_level']."</td>";
$result_output.="</tr>";
				

						}
						if($main_exam_to_question_result['question_type']=='502')// 502=video
						{

					
$result_output.="<tr>";
$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH')."</td>";
$result_output.="<td style='text-align:justify'>";
$result_output.="<img src='img/video-org.png' >";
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

$correct_answer_explode=explode(",",$query_question_audio_video_paragraph_result['correct_answer']);


$UserMultiAnswer=!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:'';
$student_answer_explode=explode(",",$UserMultiAnswer);
for ($sb = 1, $sbr = $query_question_result['total_options']; $sb <= $sbr; $sb++)
{
$result_output.="<tr>";
$result_output.="<td>".$sb."</td>";
$result_output.="<td>";
if(in_array($sb,$student_answer_explode))
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
}
else
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-empty.png'>";
}
$result_output.="</td>";
$result_output.="<td>";
if(in_array($sb,$correct_answer_explode))
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
}
else
{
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

$userAnswerQuestionId=!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:'';
if($main_exam_to_question_result['question_id']==$userAnswerQuestionId)
{		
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
}
else
{
$result_output.="<span style='color:blue'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED')."</span>";
}							


$result_output.="</td>";
$result_output.="</tr>";
$result_output.="</table>";
$result_output.="</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['Marks']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['explanation']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL')."</td>";
$result_output.="<td>".$query_question_result['difficulty_level']."</td>";
$result_output.="</tr>";
					

						}
						if($main_exam_to_question_result['question_type']=='503')// 503=audio
						{
							
$result_output.="<tr>";
$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH')."</td>";
$result_output.="<td style='text-align:justify'><img src='img/audio-org.png'>
</td>";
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
$correct_answer_explode=explode(",",$query_question_audio_video_paragraph_result['correct_answer']);
$UserMultiAnswer=!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:'';
$student_answer_explode=explode(",",$UserMultiAnswer);
for ($sb = 1, $sbr = $query_question_result['total_options']; $sb <= $sbr; $sb++)
{

$result_output.="<tr>";
$result_output.="<td>".$sb."</td>";
$result_output.="<td>";
if(in_array($sb,$student_answer_explode))
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
}
else
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-empty.png'>";
}
$result_output.="</td>";
$result_output.="<td>";
if(in_array($sb,$correct_answer_explode))
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
}
else
{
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


$userAnswerQuestionId=!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:'';
if($main_exam_to_question_result['question_id']==$userAnswerQuestionId)
{		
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
}
else
{
$result_output.="<span style='color:blue'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED')."</span>";
}								


$result_output.="</td>";
$result_output.="</tr>";
$result_output.="</table>";
$result_output.="</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['Marks']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['explanation']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL')."</td>";
$result_output.="<td>".$query_question_result['difficulty_level']."</td>";
$result_output.="</tr>";
				

						}
						if($main_exam_to_question_result['question_type']=='504')// 504=multi answer
						{
							
					
$result_output.="<tr>";
$result_output.="<td>".constant('TI_TABLE_HEADING_VIEWQUESTION_PARAGRAPH')."</td>";
$result_output.="<td style='text-align:justify'>".$query_question_description['main_question']."</td>";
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
$correct_answer_explode=explode(",",$query_question_audio_video_paragraph_result['correct_answer']);

$UserMultiAnswer=!empty($main_exam_result['user_answer'])? $main_exam_result['user_answer']:'';
$student_answer_explode=explode(",",$UserMultiAnswer);
for ($sb = 1, $sbr = $query_question_result['total_options']; $sb <= $sbr; $sb++)
{

$result_output.="<tr>";
$result_output.="<td>".$sb."</td>";
$result_output.="<td>";
if(in_array($sb,$student_answer_explode))
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
}
else
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-empty.png'>";
}
$result_output.="</td>";
$result_output.="<td>";
if(in_array($sb,$correct_answer_explode))
{
$result_output.="<img src='".$query_general_setting['g_url']."/student/img/check-box-fill.png'>";
}
else
{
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


$userAnswerQuestionId=!empty($main_exam_result['question_id'])? $main_exam_result['question_id']:'';
if($main_exam_to_question_result['question_id']==$userAnswerQuestionId)
{		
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
}
else
{
$result_output.="<span style='color:blue'>".constant('TI_TABLE_HEADING_HISTORY_MAIN_RESULT_NOT_ATTEMPTED')."</span>";
}

$result_output.="</td>";
$result_output.="</tr>";
$result_output.="</table>";
$result_output.="</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_SET_MARKS')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['Marks']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>". constant('TI_LABEL_VIEWQUESTION_EXPLANATION')."</td>";
$result_output.="<td>". $query_question_audio_video_paragraph_result['explanation']."</td>";
$result_output.="</tr>";
$result_output.="<tr>";
$result_output.="<td>".constant('TI_LABEL_VIEWQUESTION_DIFFICULTY_LEVEL')."</td>";
$result_output.="<td>".$query_question_result['difficulty_level']."</td>";
$result_output.="</tr>";

						

						}
						if($main_exam_to_question_result['question_type']=='505')// 505=single answer
						{
						}
						if($main_exam_to_question_result['question_type']=='507')// 507=fill in the blanks 
						{
						}
					}
					$result_output.="</table>";
				$result_output.="</td>";
			$result_output.="</tr>";
			$q++;
		}

	$result_output.="<tr><td>&nbsp;</td><td>&nbsp;</td></tr>";
	$result_output.="</tbody>";
$result_output.="</table>";	




	if($query_main_exam['after_exam_show_result']==0 and $query_main_exam['result_show_on_mail']==0)
	{
		echo 'Exam submitted successfully<br>Thus, Result window was auto closed';
		?>
		<br><br><br>
		<script type="text/javascript">
			function closeWindow() {
			setTimeout(function() {
			window.close();
			}, 6000);
			}
			//window.location = "home.php";
			window.onload = closeWindow();
		</script>
	<?php
	}
		
	if($query_main_exam['after_exam_show_result']==1 and $query_main_exam['result_show_on_mail']==0)
	{
		echo $result_output;
	}
	if($query_main_exam['after_exam_show_result']==0 and $query_main_exam['result_show_on_mail']==1)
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

		$mail->setFrom($g_smtp_from_mail, 'Mail from '.$query_general_setting['g_organization']);
		$mail->addAddress($to, $query_general_setting['g_organization']);     // Add a recipient
		//$mail->addAddress('ellen@example.com');               // Name is optional
		$mail->addReplyTo($g_smtp_from_mail, 'Do Not Reply');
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
		$mail->send();
		


	}	
	if($query_main_exam['result_show_on_mail']==1 and $query_main_exam['after_exam_show_result']==1)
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
		$mail->addReplyTo($g_smtp_from_mail, 'Do NOt Reply');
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
		$mail->send();
	}
	
}
else
{

	echo 'Exam submitted successfully<br/>Thus, Result window was auto closed';
	?>
		<script type="text/javascript">
			function closeWindow() {
			setTimeout(function() {
			window.close();
			}, 4000);
			}
			//window.location = "home.php";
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