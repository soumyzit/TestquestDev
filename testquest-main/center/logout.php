<?php
include("include/configure.php");
include ("login_check.php");
if(isset($_SESSION['center_id']) and isset($_SESSION['email_address']) and isset($_SESSION['center_account_number']) and isset($_SESSION['center_languages_id']) and isset($_SESSION['token_center']))
{
	// Delete token 
	$center_id=$_SESSION['center_id'];
    $email_address = mysqli_real_escape_string($con,$_SESSION['email_address']);
    
    mysqli_query($con, "delete from center_token where center_id='".$center_id."' and  email_address='".$email_address."'");

    // Destroy session
    session_destroy();
	redirect_to('index.php');
}else{
	redirect_to('index.php');
}
?>



