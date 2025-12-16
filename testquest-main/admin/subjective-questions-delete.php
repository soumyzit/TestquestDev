<?php
include('include/configure.php');
include('login_check.php');
$languages = get_languages();
if(isset($_GET['qid']) and isset($_GET['sid']))
{
	$question_id=decrypt_string($_GET['qid']);

	$update=mysqli_query($con,"DELETE FROM descriptive_question where question_id='".$question_id."'");
	$question_description=mysqli_query($con,"DELETE FROM descriptive_question_description where question_id='".$question_id."'");
	if($update)
	{
		redirect_to("subjective-questions-view.php?&sid=".$_GET['sid']);
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>
