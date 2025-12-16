<?php
include('include/configure.php');
if(isset($_GET['student_id']))
{
	$student_id=decrypt_string($_GET['student_id']);
	$query=mysqli_query($con,"delete from student where student_id='$student_id'");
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