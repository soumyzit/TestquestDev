<?php
include("include/configure.php");
include ("login_check.php");
if(isset($_SESSION['faculty_id'])  and isset($_SESSION['faculty_email']) and isset($_SESSION['faculty_subject_name']) and isset($_SESSION['faculty_languages_id'])  and isset($_SESSION['token_faculty'])){
// Delete token 
	$faculty_id=$_SESSION['faculty_id'];
    $faculty_email = mysqli_real_escape_string($con,$_SESSION['faculty_email']);
    
    mysqli_query($con, "delete from faculty_token where faculty_id='".$faculty_id."' and  faculty_email='".$faculty_email."'");

    // Destroy session
    session_destroy();
	redirect_to('index.php');
}else{
	redirect_to('index.php');
}
?>

