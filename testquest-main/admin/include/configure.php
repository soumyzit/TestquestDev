<?php
ini_set('session.gc_maxlifetime', '36000');
ini_set('session.gc_probability', 1);
ini_set('session.gc_divisor', 100);
session_start();
include("../mysql_connection.php");
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));
if(empty($_SESSION['admin_languages_directory']))
{
	include("include/languages/".$query_general_setting['g_language_default_directory']."/".$query_general_setting['g_language_default_directory'].".php");
}
else
{
	include("include/languages/".$_SESSION['admin_languages_directory']."/".$_SESSION['admin_languages_directory'].".php");
}
include("function.php");
date_default_timezone_set($query_general_setting["g_timezone"]);
date_default_timezone_get();


if(count($_SESSION)>0)
{	
	$admin_area_permistion = isset($_SESSION['admin_area_permistion'])? $_SESSION['admin_area_permistion']: false;
	if(basename(url())!="index.php" or basename(url())!="index.php?log=1")
	{
		$explode_permistion=explode(",",$admin_area_permistion);
		
	}
}
else
{
	$explode_permistion=array();
}
?>