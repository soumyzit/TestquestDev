<?php
include('include/configure.php');
if(!in_array("15.2.8", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
if(isset($_GET['ecid']))
{
	$ec_id=decrypt_string($_GET['ecid']);
	$update=mysqli_query($con,"delete from exam_covered where ec_id = '".$ec_id."'");	
	if($update)
	{
		redirect_to("exam-covered.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>