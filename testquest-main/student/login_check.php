<?php
if(isset($_SESSION['student_id']) and isset($_SESSION['student_email_address']) and isset($_SESSION['student_account_number'])  and isset($_SESSION['student_languages_id']) and isset($_SESSION['token_student'])) { 
    $result = mysqli_query($con, "SELECT student_token FROM student_token where student_id='".$_SESSION['student_id']."' and  student_email='".$_SESSION['student_email_address']."'");
 
    if(mysqli_num_rows($result) > 0) {      
        $row = mysqli_fetch_array($result); 
        $token = $row['student_token']; 
		if($_SESSION['token_student'] != $token){          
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