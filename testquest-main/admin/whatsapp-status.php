<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['wid']))
{
	$whatsapp_id=decrypt_string($_GET['wid']);
	$select=mysqli_query($con,"select * from whatsapp where whatsapp_id='".$whatsapp_id."'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->whatsapp_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update whatsapp set whatsapp_status='".$status_state."' where whatsapp_id='".$whatsapp_id."'");
		if($update)
		{
			redirect_to("whatsapp.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>