<?Php
include('include/configure.php');
//echo date("d/m/y : H:i:s", time());
 $exam_id=decrypt_string($_GET["exam_id"]);
 $token= $_GET['token'];

$query_exam=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM practice_exam where exam_id='".$exam_id."'"));
$query_description=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM practice_exam_description where exam_id='".$exam_id."' and languages_id='".$_SESSION['student_languages_id']."'"));

if($query_exam['re_exam_day']==0)
{
	
	
	$query1 = "select max(id) as main_exam_status_id, max(exam_date) as max_date from practice_exam_status where subject_choose='".$query_exam['subject_choose']."' and center_id='".$_SESSION['center_id']."' and exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."'";

	$result1 = mysqli_query($con,$query1);
	$row1 = mysqli_fetch_array($result1);
	$date2= $row1['max_date'];
	$main_exam_status_id= $row1['main_exam_status_id'];

	$query_status_result = mysqli_fetch_array(mysqli_query($con,"select * from practice_exam_status where subject_choose='".$query_exam['subject_choose']."' and center_id='".$_SESSION['center_id']."' and exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."' and id='".$main_exam_status_id."'"));


	$Exam_status= $query_status_result['status'];


	if($Exam_status==1)
	{?>
		<a style="cursor:pointer;" onclick="isChecked(); return false;"><div class="btn btn-gray btn-small "><i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM');?></div></a>
			
		<?php
	
	}
	else if($Exam_status==2)
	{?>

		<a style="cursor:pointer;"><div class="btn btn-black btn-small "><i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_FINISH_EXAM');?> </div></a>
			
		<?php
	
	}
	else
	{
		$date1 = date('Y-m-d');
		$days = floor(abs((strtotime($date1) - strtotime($date2))) / (60 * 60 * 24));
		$re_exam_day=$query_exam['re_exam_day'];
		$Diff_day_sow_your_exam=$query_exam['re_exam_day']-$days;
		if($days >= $re_exam_day)
		{
			?>
			<a style="cursor:pointer;" onclick="isChecked(); return false;"><div class="btn btn-gray btn-small "><i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM');?></div></a>
				
			<?php
		}
		else
		{
			?>
			<a style="cursor:pointer;"><div class="btn btn-red btn-small "><i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM');?></div></a>
			
			<?php
		}

	}
	
}
else
{
	


	$query1 = "select max(id) as main_exam_status_id, max(exam_date) as max_date from practice_exam_status where subject_choose='".$query_exam['subject_choose']."' and center_id='".$_SESSION['center_id']."' and exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."'";

	$result1 = mysqli_query($con,$query1);
	$row1 = mysqli_fetch_array($result1);
	$date2= $row1['max_date'];
	$main_exam_status_id= $row1['main_exam_status_id'];
	
	if($main_exam_status_id=='')
	{
		$Exam_status= 0;
	}
	else
	{
		$query_status_result = mysqli_fetch_array(mysqli_query($con,"select * from practice_exam_status where subject_choose='".$query_exam['subject_choose']."' and center_id='".$_SESSION['center_id']."' and exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."' and id='".$main_exam_status_id."'"));
		$Exam_status= $query_status_result['status'];
	}
	
	
	

	
	if($Exam_status==1)
	{?>
		<a style="cursor:pointer;" onclick="isChecked(); return false;"><div class="btn btn-gray btn-small "><i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM');?></div></a>
			
		<?php
	
	}
	
	else
	{
		$date1 = date('Y-m-d');
		$days = floor(abs((strtotime($date1) - strtotime($date2))) / (60 * 60 * 24));
		$re_exam_day=$query_exam['re_exam_day'];
		$Diff_day_sow_your_exam=$query_exam['re_exam_day']-$days;
		
		if($days >= $re_exam_day)
		{
			?>
			<a style="cursor:pointer;" onclick="isChecked(); return false;"><div class="btn btn-gray btn-small "><i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM');?></div></a>
				
			<?php
		}
		else if($Exam_status==2)
		{?>

			<a style="cursor:pointer;"><div class="btn btn-black btn-small "><i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_FINISH_EXAM');?> </div></a>
				
			<?php
		
		}
		else
		{
			?>
			<a style="cursor:pointer;"><div class="btn btn-red btn-small "><i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM');?></div></a>
			
			<?php
		}

	}
	
}