<?php
include('include/configure.php');
if($_REQUEST)
{
	$username 	= $_REQUEST['username'];
	$query = "select * from student where username = '".strtolower($username)."'";
	$results = mysqli_query($con,$query) or die('Error!');
	
	if(mysqli_num_rows(@$results) > 0) // not available
	{
		echo '<div id="Error" style="color:red;font-weight:strong">'.constant("TI_MANAGE_REGISTRATION_USERNAME_ERROR").'</div>';
	}
	else
	{
		echo '<div id="Success" style="color:green;font-weight:strong">'.constant("TI_MANAGE_REGISTRATION_USERNAME_SUCCESS").'</div>';
	}
	
}?>