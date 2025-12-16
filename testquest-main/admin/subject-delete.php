<?php
include('include/configure.php');
if(!in_array("3", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['sid']))
{
	$subjects_id=decrypt_string($_GET['sid']);

	$update=mysqli_query($con,"delete from subj, subjdep using subjects subj, subjects_description subjdep where subj.subjects_id = '".$subjects_id."' and subj.subjects_id=subjdep.subjects_id");
	if($update)
	{
		redirect_to("subject.php");
	}
	else
	{
		echo mysqli_error($con);
	}
}
?>