<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['languages_id']))
{
	$languages_id=decrypt_string($_GET['languages_id']);
	$select_language=mysqli_fetch_array(mysqli_query($con,"select * from languages where languages_id='$languages_id'"));	

	$update=mysqli_query($con,"update faculty set faculty_language_default_name='".$select_language['name']."',faculty_language_default_code='".$select_language['code']."',faculty_language_default_id='".$select_language['languages_id']."',faculty_language_default_directory='".$select_language['directory']."' where faculty_id='".$_SESSION['faculty_id']."'");

	if($update)
	{
		$query_faculty_set_lan=mysqli_fetch_array(mysqli_query($con,"select * from faculty where faculty_id='".$_SESSION['faculty_id']."'"));
		
		$_SESSION['faculty_languages_id'] = $query_faculty_set_lan['faculty_language_default_id'];
		$_SESSION['faculty_languages_code'] = $query_faculty_set_lan['faculty_language_default_code'];
		$_SESSION['faculty_languages_name'] = $query_faculty_set_lan['faculty_language_default_name'];
		$_SESSION['faculty_languages_directory'] = $query_faculty_set_lan['faculty_language_default_directory'];
		
		redirect_to("languages.php");
	}
	else
	{
		echo mysqli_error($con);
	} 
}














