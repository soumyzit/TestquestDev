<?php
include("include/configure.php");
include ("login_check.php");
if(isset($_SESSION['admin_id']) and isset($_SESSION['admin_email']) and isset($_SESSION['admin_user_name'])  and isset($_SESSION['admin_name']) and isset($_SESSION['token'])){
	// Delete token 
	$admin_id=$_SESSION['admin_id'];
    $admin_email = mysqli_real_escape_string($con,$_SESSION['admin_email']);
    
    mysqli_query($con, "delete from admin_token where admin_id='".$admin_id."' and  admin_email='".$admin_email."'");

    // Destroy session
    session_destroy();
	redirect_to('index.php');
}else{
	redirect_to('index.php');
}
?>