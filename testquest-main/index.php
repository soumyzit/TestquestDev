<?php 
error_reporting (E_ALL ^ E_NOTICE);
include("mysql_connection.php");
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));
include('english.php');
if($query_general_setting['Home_Page_Status']==1)
{
	include('home_2.php');//website page
}
else
{
	include('home_1.php');// single page
}
?>
