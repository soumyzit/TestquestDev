<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header-main-exam.php');
$languages = get_languages();
$student_languages_id=$_SESSION['student_languages_id'];
?>

<script src="ckeditor/plugins/ckeditor_wiris/integration/WIRISplugins.js?viewer=image"></script>

<?php
$message_success="";
$error="";
if(isset($_POST['exam_id']))
{	
	$exam_id=decrypt_string($_POST['exam_id']);
	$center_id=$_SESSION['center_id'];


	$query=mysqli_query($con,"select * from descriptive_main_exam where exam_id='".$exam_id."' and exam_status=1");
	$row_main_exam=mysqli_fetch_array($query);

	if($row_main_exam['re_exam_day']==0)//0=given exam only one time
	{
		$query_check_status = "select * from descriptiv_main_exam_status where  subject_choose='".$row_main_exam['subject_choose']."' and center_id='".$center_id."' and exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."'";

		$check_exam_status=mysqli_num_rows(mysqli_query($con,$query_check_status));
		if($check_exam_status >=1)
		{	
			$error .=constant('TI_EXAM_RESULT_ERROR_AFTER_DAYS_STATUS');
		}
		else
		{		
		
			$query_main_exam_status = mysqli_query($con,"select max(exam_date) from descriptiv_main_exam_status where center_id='".$center_id."' and exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."'");	
			$result_query_main_exam_status = mysqli_fetch_row($query_main_exam_status);
			$current_date = date('Y-m-d');
			$exam_attemp_date= $result_query_main_exam_status[0];
			
			$days = floor(abs((strtotime($current_date) - strtotime($exam_attemp_date))) / (60 * 60 * 24));
			$re_exam_day=$row_main_exam['re_exam_day'];
			$diff_day_show_your_exam=$row_main_exam['re_exam_day']-$days;

			$query_no_of_attemps_exam = "select max(noofattemps) from descriptiv_main_exam_status where center_id='".$center_id."' and exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."'";

			$result_no_of_attemps_exam = mysqli_query($con,$query_no_of_attemps_exam);
			$row_no_of_attemps_exam = mysqli_fetch_row($result_no_of_attemps_exam);
			$no_of_attemps_exam = $row_no_of_attemps_exam[0]+1;
			if($days >= $re_exam_day)
			{
				$current_time=date("G:i:s");
				
				$query_main_exam=mysqli_fetch_array(mysqli_query($con,"select * from descriptive_main_exam where exam_id='".$exam_id."'"));
				$query_main_exam_name=mysqli_fetch_array(mysqli_query($con,"select * from main_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['student_languages_id']."'"));

				$category_id=$query_main_exam['category_id'];
				$subcategory_id=$query_main_exam['subcategories_id'];
				$subject_choose=$query_main_exam['subject_choose'];				
				$exam_name=$query_main_exam_name['exam_name'];
				$exam_duration=$query_main_exam['exam_duration'];
			

			
				$query_main_exam_status=mysqli_query($con,"insert into descriptiv_main_exam_status (category_id, subcategory_id, subject_choose, exam_id, center_id, student_id, exam_date, status, noofattemps,exam_finish_time) values('".$category_id."', '".$subcategory_id."', '".$subject_choose."', '".$exam_id."', '".$center_id."', '".$_SESSION['student_id']."', now(), '1', '".$no_of_attemps_exam."','".$current_time."')");
				$last_insert_id_for_main_exam_status=mysqli_insert_id($con);

				$current_date_now=date("Y-m-d");

				$query_select_exam_duration=mysqli_fetch_array(mysqli_query($con,"select * from descriptive_exam_duration where exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."' and exam_attempt_date='".$current_date_now."' ORDER BY exam_duration_id DESC LIMIT 1"));

				$query=mysqli_query($con,"update descriptive_exam_duration set finish_exam=1, student_exam_finish_time='".$current_time."' where exam_duration_id='".$query_select_exam_duration['exam_duration_id']."'");

$row_main_exam['questions_id'];		
$questions_id_explode=explode(',',$row_main_exam['questions_id']);
$count_questions_id=count($questions_id_explode);

$marks_array=array();
for($sum=0; $sum<$count_questions_id; $sum++)
{
	$query_descriptive_question_marks=mysqli_fetch_array(mysqli_query($con,"SELECT Marks FROM descriptive_question where question_id='".$questions_id_explode[$sum]."'"));
	$marks_array[]=$query_descriptive_question_marks['Marks'];

}
$total_marks=array_sum($marks_array);				

$query_insert_descriptive_main_exam_result=mysqli_query($con,"insert into descriptive_main_exam_result (exam_id, student_id, center_id,subjects_id,total_marks,total_marks_obtain, exam_given_date, exam_finish_time, main_exam_status_id,student_language_id,check_by_teacher,question_id) values('".$exam_id."', '".$_SESSION['student_id']."', '".$center_id."', '".$row_main_exam['subject_choose']."', '".$total_marks."', '0.00', now(), '".$current_time."', '".$last_insert_id_for_main_exam_status."', '".$student_languages_id."','0', '".$row_main_exam['questions_id']."')");	
	
	
				
for($que=0;$que<$count_questions_id;$que++)
{
	$Answer_descriptive="Answer_descriptive_".$questions_id_explode[$que];
	$descriptive_question_marks=mysqli_fetch_array(mysqli_query($con,"SELECT Marks FROM descriptive_question where question_id='".$questions_id_explode[$que]."'"));

	$query_insert=mysqli_query($con,"insert into descriptive_main_exam_result_answer (exam_id, student_id, center_id,subjects_id, question_id, each_question_marks, each_question_obtain_marks, student_answer, languages_id,main_exam_status_id, exam_given_date) values('".$exam_id."', '".$_SESSION['student_id']."', '".$center_id."', '".$row_main_exam['subject_choose']."', '".$questions_id_explode[$que]."', '".$descriptive_question_marks['Marks']."', '0.00', '".$_POST[$Answer_descriptive]."', '".$student_languages_id."', '".$last_insert_id_for_main_exam_status."', now())");
}	

			


			$message_success.="Exam submit successfully";	

			
			}
			else
			{
				$error .= constant('TI_EXAM_RESULT_ERROR_AFTER_DAYS').'&nbsp;<strong>'.$diff_day_show_your_exam.'</strong>&nbsp;'.constant('TI_EXAM_RESULT_ERROR_DAY');
			}
		}
	}
	else
	{	}
}
else
{

}

########################################################################################################################




?>		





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
	echo "Exam finish successfully ";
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