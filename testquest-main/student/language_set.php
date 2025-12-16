<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['languages_id']))
{
	$languages_id=decrypt_string($_GET['languages_id']);
	$select_language=mysqli_fetch_array(mysqli_query($con,"select * from languages where languages_id='$languages_id'"));

	$update=mysqli_query($con,"update student set student_language_default_name='".$select_language['name']."',student_language_default_code='".$select_language['code']."',student_language_default_id='".$select_language['languages_id']."',student_language_default_directory='".$select_language['directory']."' where student_id='".$_SESSION['student_id']."'");

	if($update)
		{
			$query_centr_set_lan=mysqli_fetch_array(mysqli_query($con,"select * from student where student_id='".$_SESSION['student_id']."'"));
			
			$_SESSION['student_languages_id'] = $query_centr_set_lan['student_language_default_id'];
			$_SESSION['student_languages_code'] = $query_centr_set_lan['student_language_default_code'];
			$_SESSION['student_languages_name'] = $query_centr_set_lan['student_language_default_name'];
			$_SESSION['student_languages_directory'] = $query_centr_set_lan['student_language_default_directory'];
			
			redirect_to("languages.php");
		}
		else
		{
			echo mysqli_error($con);
		}
}
?>