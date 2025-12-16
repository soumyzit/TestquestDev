<?php
include('include/configure.php');
include('login_check.php');
$languages = get_languages();
if(isset($_GET['question_id']))
{
	$question_id=decrypt_string($_GET['question_id']);

	$update=mysqli_query($con,"DELETE FROM question where question_id='$question_id'");
	$question_description=mysqli_query($con,"DELETE FROM question_description where question_id='$question_id'");
	$question_audio_video_paragraph=mysqli_query($con,"DELETE FROM question_audio_video_paragraph where question_id='$question_id'");

	if($update)
	{
		redirect_to("viewquestion.php?&subjects_id=".$_GET['subjects_id']);
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>
