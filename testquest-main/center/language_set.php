<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['languages_id']))
{
	$languages_id=decrypt_string($_GET['languages_id']);
	$select_language=mysqli_fetch_array(mysqli_query($con,"select * from languages where languages_id='$languages_id'"));

	$update=mysqli_query($con,"update center set center_language_default_name='".$select_language['name']."',center_language_default_code='".$select_language['code']."',center_language_default_id='".$select_language['languages_id']."',center_language_default_directory='".$select_language['directory']."' where center_id='".$_SESSION['center_id']."'");

	if($update)
		{
			$query_centr_set_lan=mysqli_fetch_array(mysqli_query($con,"select * from center where center_id='".$_SESSION['center_id']."'"));
			
			$_SESSION['center_languages_id'] = $query_centr_set_lan['center_language_default_id'];
			$_SESSION['center_languages_code'] = $query_centr_set_lan['center_language_default_code'];
			$_SESSION['center_languages_name'] = $query_centr_set_lan['center_language_default_name'];
			$_SESSION['center_languages_directory'] = $query_centr_set_lan['center_language_default_directory'];
			redirect_to("languages.php");
		}
		else
		{
			echo mysqli_error($con);
		}



}
?>