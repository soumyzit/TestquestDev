<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['wid']))
{
	$whatsapp_id=decrypt_string($_GET['wid']);	
	$update=mysqli_query($con,"DELETE FROM whatsapp where whatsapp_id='".$whatsapp_id."'");
	if($update)
	{
		redirect_to("whatsapp.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>