<?php
include("mysql_connection.php");
include('english.php');
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));

if(isset($_POST['email']))
{
	$email = $_POST['email'];
	$query=mysqli_query($con,"SELECT * from news_letter_subscribe where email_Id ='".$email."'");
	$numrows=mysqli_num_rows($query);
	if($numrows>0)
	{
		echo "<span style='color:red; font-weight:bold;'>".constant("TI_WEBSITE_HOME_NEWSLETTER_ERROR_MESSAGE_1")."</span>";
	}
	else
	{
		$query_insert=mysqli_query($con,"insert into news_letter_subscribe (email_Id,subscribe_date, 	subscribe_or_not_subscribe) values('".$email."',now(),1)");
		if($query_insert){
		echo "<span style='color:green; font-weight:bold;'>".constant("TI_WEBSITE_HOME_NEWSLETTER_SUCCESS_MESSAGE_1")."</span>";
		}
		else{
		echo "<span style='color:red; font-weight:bold;'>".constant("TI_WEBSITE_HOME_NEWSLETTER_ERROR_MESSAGE_2")."</span>";
		}
	}
}
?>