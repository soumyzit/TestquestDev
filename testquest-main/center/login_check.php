<?php
if(isset($_SESSION['center_id']) and isset($_SESSION['email_address']) and isset($_SESSION['center_account_number']) and isset($_SESSION['center_languages_id']) and isset($_SESSION['token_center']))
{
	$result = mysqli_query($con, "SELECT token FROM center_token where center_id='".$_SESSION['center_id']."' and  email_address='".$_SESSION['email_address']."'");
    if(mysqli_num_rows($result) > 0) {      
        $row = mysqli_fetch_array($result); 
        $token = $row['token']; 
		if($_SESSION['token_center'] != $token){          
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
?>