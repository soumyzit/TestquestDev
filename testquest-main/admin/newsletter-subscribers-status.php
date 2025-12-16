<?php
include('include/configure.php');
if(!in_array("15.2.7", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['nid']))
{
	$newslatter_id=decrypt_string($_GET['nid']);
	$select=mysqli_query($con,"select * from news_letter_subscribe where newslatter_id='".$newslatter_id."'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->subscribe_or_not_subscribe;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update news_letter_subscribe set subscribe_or_not_subscribe='".$status_state."' where newslatter_id='".$newslatter_id."'");
		if($update)
		{
			redirect_to("newsletter-subscribers.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>