<?php
include('include/configure.php');
if(!in_array("11", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['sid']))
{
	$student_id=decrypt_string($_GET['sid']);
	$select=mysqli_query($con,"select * from student where student_id='".$student_id."'");
	while($row=mysqli_fetch_object($select))
	{
		$status_var=$row->status;
		if($status_var=='0')
		{
			$status_state=1;
		}
		else
		{
			$status_state=0;
		}
		$update=mysqli_query($con,"update student set status='".$status_state."' where student_id='".$student_id."'");
		if($update)
		{
			redirect_to("student.php");
		}
		else
		{
			echo mysqli_error($con);
		}
	}
}
?>