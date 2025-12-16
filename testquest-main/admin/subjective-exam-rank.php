<?php
include('include/configure.php');
if(!in_array("6.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
if(isset($_GET['eid']))
{
	$exam_id=decrypt_string($_GET['eid']);



	$query_rank=mysqli_query($con,"SELECT id,exam_id,student_id, user_score, token, FIND_IN_SET( user_score, ( SELECT GROUP_CONCAT( DISTINCT user_score ORDER BY user_score DESC ) FROM descriptiv_main_exam_status where exam_id='".$exam_id."')) AS student_rank FROM descriptiv_main_exam_status where exam_id='".$exam_id."' and status=2");
	
	$TotalRows=mysqli_num_rows($query_rank);
	$i=0;
	while($result_rank=mysqli_fetch_array($query_rank))
	{$i++;
		  $rank= $result_rank['student_rank'];
		  $student_id= $result_rank['student_id'];
		  $token= $result_rank['token'];
		  $query_updat=mysqli_query($con,"update descriptiv_main_exam_status set student_rank='".$rank."' where exam_id='".$exam_id."' and student_id='".$student_id."' and token='".$token."'");
		  
		if($i==$TotalRows)	
		{
			redirect_to("subjective-exam.php?r=Gentate");
		}		
		 
	}
	//redirect_to("subjective-exam.php");
}
?>