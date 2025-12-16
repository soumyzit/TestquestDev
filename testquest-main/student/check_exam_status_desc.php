<?Php
include('include/configure.php');
$exam_id=decrypt_string($_GET["exam_id"]);
$token=$_GET["token"];

$query_main_exam = mysqli_fetch_array(mysqli_query($con,"select exam_time,exam_date,exam_duration from descriptive_main_exam where exam_id='".$exam_id."'"));

$Date=date('Y-m-d');
$exam_date=strtotime($query_main_exam['exam_date']);
$current_date=strtotime($Date);

$exam_time=$query_main_exam['exam_time'];
$Time = date("H:i:s");
list($cur_hor, $cur_min, $cur_sec) = explode(':', $Time);
$current_time=$cur_hor.':'.$cur_min;

$exam_duration='+'.$query_main_exam['exam_duration'].' minutes';
$cenvertedTime = date('H:i',strtotime($exam_duration,strtotime($exam_time)));
if($current_time >= $exam_time and $current_date==$exam_date and $current_time <= $cenvertedTime)
{

	$query1 = "select * from descriptiv_main_exam_status where center_id='".$_SESSION['center_id']."' and exam_id='".$exam_id."' and student_id='".$_SESSION['student_id']."'";
	$check_exam_query1=mysqli_num_rows(mysqli_query($con,$query1));
	$query1_result = mysqli_fetch_array(mysqli_query($con,$query1));
	
	
	
	if((!empty($query1_result['status'])? $query1_result['status']:false)==1)
	{?>
		<a style="cursor:pointer;" onclick="isChecked(); return false;"><div class="btn btn-gray btn-small "><i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM');?></div></a>

	<?php }
	else if((!empty($query1_result['status'])? $query1_result['status']:false)==2)
	{
		?>

		<a style="cursor:pointer;"><div class="btn btn-black btn-small "><i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_FINISH_EXAM');?> </div></a>
			
		<?php
	}
	else
	{
		?>
		<a style="cursor:pointer;" onclick="isChecked(); return false;"><div class="btn btn-gray btn-small "><i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_EXAM');?> </div></a>
	<?php

	}
}
else
{
	if($current_date==$exam_date)
	{
	?>
		<a style="cursor:pointer;"><div class="btn btn-red btn-small "><i class="icon-play-circle icon-1x"></i>&nbsp; <?php echo constant('TI_CHECK_STATUS_EXAM_STAET');?> <?php echo date_convert_fech($query_main_exam['exam_date']).'&nbsp;&#64;&nbsp;'.DATE("g:i a", STRTOTIME($exam_time));?></div></a>
	<?php
	}
	else
	{
		if($current_date<$exam_date)
		{
			?>
			<a style="cursor:pointer;"><div class="btn btn-red btn-small "><?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_END_SUBJECTIVE_EXAM');?> <?php echo date_convert_fech($query_main_exam['exam_date']);?></div></a>
		<?php
		}
		if($current_date>$exam_date)
		{
			?>
		<a style="cursor:pointer;"><div class="btn btn-red btn-small "><?php echo constant('TI_BUTTON_TERMSANDCONDITIONS_START_SUBJECTIVE_EXAM');?> <?php echo date_convert_fech($query_main_exam['exam_date']);?></div></a>
	<?php
		}
	
		
	}
}