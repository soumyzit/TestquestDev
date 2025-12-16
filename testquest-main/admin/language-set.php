<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['lid']))
{
	$languages_id=decrypt_string($_GET['lid']);
	$select_language=mysqli_fetch_array(mysqli_query($con,"select * from languages where languages_id='$languages_id'"));

	$name=$select_language['name'];
	$code=$select_language['code'];
	$directory=$select_language['directory'];

	$query_update_general_setting=mysqli_query($con,"update general_setting set g_language_default_name='".$name."',g_language_default_code='".$code."',g_language_default_id='".$languages_id."',g_language_default_directory='".$directory."' where g_id=1");

	if($query_update_general_setting)
	{
		$query_general_language=mysqli_fetch_array(mysqli_query($con,"select g_language_default_id, g_language_default_code, g_language_default_name, g_language_default_directory from general_setting where g_id=1"));

		$_SESSION['admin_languages_id'] = $query_general_language['g_language_default_id'];
		$_SESSION['admin_languages_code'] = $query_general_language['g_language_default_code'];
		$_SESSION['admin_languages_name'] = $query_general_language['g_language_default_name'];
		$_SESSION['admin_languages_directory'] = $query_general_language['g_language_default_directory'];
		redirect_to("languages.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>