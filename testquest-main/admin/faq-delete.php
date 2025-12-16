<?php
include('include/configure.php');
if(!in_array("15.2.6", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
if(isset($_GET['fid']))
{
	$faq_id=decrypt_string($_GET['fid']);	

	$update=mysqli_query($con,"delete from faq where faq_id = '".$faq_id."'");

	if($update)
	{
		redirect_to("faq.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>