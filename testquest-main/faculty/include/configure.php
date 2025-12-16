<?php
ini_set('session.gc_maxlifetime', '36000');
ini_set('session.gc_probability', 1);
ini_set('session.gc_divisor', 100);
session_start();
//$currentTimeoutInSecs = ini_get('session.gc_maxlifetime');

include("../mysql_connection.php");
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));



if(isset($_SESSION['faculty_id']))
{
	$query_faculty_language=mysqli_fetch_array(mysqli_query($con,"select * from faculty where faculty_id='".$_SESSION['faculty_id']."'"));

	if(empty($_SESSION['faculty_languages_directory']))
	{
		include("include/languages/".$query_faculty_language['faculty_language_default_directory']."/".$query_faculty_language['faculty_language_default_directory'].".php");
	}
	else
	{
		include("include/languages/".$_SESSION['faculty_languages_directory']."/".$_SESSION['faculty_languages_directory'].".php");
	}
}
else
{
	
		include("include/languages/".$query_general_setting['g_language_default_directory']."/".$query_general_setting['g_language_default_directory'].".php");
	
}
include("function.php");
date_default_timezone_set($query_general_setting["g_timezone"]);
date_default_timezone_get();
?>