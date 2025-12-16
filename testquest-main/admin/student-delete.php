<?php
include('include/configure.php');
if(!in_array("11", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
if(isset($_GET['sid']))
{
	$student_id=decrypt_string($_GET['sid']);
	$query=mysqli_query($con,"delete from student where student_id='".$student_id."'");
	if($query)
	{
		redirect_to("student.php");
	}
	else
	{
		mysqli_error($con);
	}
}
?>