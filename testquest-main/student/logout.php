<?php
include("include/configure.php");
include ("login_check.php");
if(isset($_SESSION['student_id']) and isset($_SESSION['student_email_address']) and isset($_SESSION['student_account_number'])  and isset($_SESSION['student_languages_id']) and isset($_SESSION['token_student'])) { 

	// Delete token 
	$student_id=$_SESSION['student_id'];
    $student_email = mysqli_real_escape_string($con,$_SESSION['student_email_address']);
    
    mysqli_query($con, "delete from student_token where student_id='".$student_id."' and  student_email='".$student_email."'");

    // Destroy session
    session_destroy();
	redirect_to('index.php');
}else{
	redirect_to('index.php');
}
?>