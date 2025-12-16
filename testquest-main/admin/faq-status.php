<?php
include('include/configure.php');
if(!in_array("15.2.6", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['fid']))
{
	$faq_id=decrypt_string($_GET['fid']);
	$select=mysqli_query($con,"select * from faq where faq_id='$faq_id'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->faq_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update faq set faq_status='$status_state' where faq_id='$faq_id' ");
		if($update)
		{
			redirect_to("faq.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>