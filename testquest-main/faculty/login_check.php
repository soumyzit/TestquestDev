<?php
if(isset($_SESSION['faculty_id'])  and isset($_SESSION['faculty_email']) and isset($_SESSION['faculty_subject_name']) and isset($_SESSION['faculty_languages_id'])  and isset($_SESSION['token_faculty']))
{
	 $result = mysqli_query($con, "SELECT token FROM faculty_token where faculty_id='".$_SESSION['faculty_id']."' and  faculty_email='".$_SESSION['faculty_email']."'");
	 if(mysqli_num_rows($result) > 0) {      
        $row = mysqli_fetch_array($result); 
        $token = $row['token']; 
		if($_SESSION['token_faculty'] != $token){          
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