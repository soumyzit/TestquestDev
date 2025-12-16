<?php
include('include/configure.php');
if(!in_array("15.2.8", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['ecid']))
{
	$ec_id=decrypt_string($_GET['ecid']);
	$select=mysqli_query($con,"select * from exam_covered where ec_id='".$ec_id."'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->exam_covered_status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update exam_covered set exam_covered_status='".$status_state."' where ec_id='".$ec_id."'");
		if($update)
		{
			redirect_to("exam-covered.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>