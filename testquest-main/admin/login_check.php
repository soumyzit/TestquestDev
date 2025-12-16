<?php
if(isset($_SESSION['admin_id']) and isset($_SESSION['admin_email']) and isset($_SESSION['admin_user_name'])  and isset($_SESSION['admin_area_permistion']) and isset($_SESSION['token'])) { 
    $result = mysqli_query($con, "SELECT token FROM admin_token where admin_id='".$_SESSION['admin_id']."' and  admin_email='".$_SESSION['admin_email']."'");
 
    if(mysqli_num_rows($result) > 0) {      
        $row = mysqli_fetch_array($result); 
        $token = $row['token']; 
		if($_SESSION['token'] != $token){          
            session_destroy();
			redirect_to('index.php');    
        }		
    }     
}
else
{
	session_destroy();
	redirect_to('index.php'); 
}