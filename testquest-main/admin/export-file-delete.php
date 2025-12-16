<?php
include('include/configure.php');
include('login_check.php');
if(isset($_GET['bid']))
{
	$path=$_GET['bid'];
	$update=unlink("export/".$path);
	if($update)
	{
		redirect_to("export-data.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>