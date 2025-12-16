<?php
include('include/configure.php');
if(!isset($_POST['email']) || empty($_POST['email']))
{		
	redirect_to('index.php?blank=1');
}
else
{
	require 'PHPMailerAutoload.php';
	$g_smtp_host_name=$query_general_setting['g_smtp_host_name'];
	$g_smtp_user_name=$query_general_setting['g_smtp_user_name'];
	$g_smtp_password=$query_general_setting['g_smtp_password'];
	$g_smtp_port=$query_general_setting['g_smtp_port'];
	$g_smtp_secure=$query_general_setting['g_smtp_secure'];
	$g_smtp_from_mail=$query_general_setting['g_smtp_from_mail'];
	$g_enable_smtp_authentication=$query_general_setting['g_enable_smtp_authentication'];

	$query="select * from center where email_address='".$_POST['email']."'";
	$result_set = mysqli_query($con,$query);
	if (mysqli_num_rows($result_set) == 1) 
	{
		$found_user = mysqli_fetch_array($result_set);
		$to =$_POST['email'];
		$subject="Forgot Password From "." ".$query_general_setting['g_organization'];
		$mail = new PHPMailer;
		//$mail->SMTPDebug = 3;                               // Enable verbose debug output

		$mail->isSMTP();                                      // Set mailer to use SMTP
		$mail->Host = $g_smtp_host_name;  // Specify main and backup SMTP servers
		$mail->SMTPAuth = $g_enable_smtp_authentication;                               // Enable SMTP authentication
		$mail->Username = $g_smtp_user_name;                 // SMTP username
		$mail->Password = $g_smtp_password;                           // SMTP password
		$mail->SMTPSecure = $g_smtp_secure;                           // Enable TLS encryption, `ssl` also accepted
		$mail->Port = $g_smtp_port;                                    // TCP port to connect to

		$mail->setFrom($g_smtp_from_mail, 'Forgot Password Mail from '.$query_general_setting['g_organization']);
		$mail->addAddress($to, $query_general_setting['g_organization']);     // Add a recipient
		//$mail->addAddress('ellen@example.com');               // Name is optional
		
		$mail->addReplyTo($g_smtp_from_mail, 'Do Not Reply');
		//$mail->addCC('cc@example.com');
		//$mail->addBCC('bcc@example.com');

		//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
		//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
		$mail->isHTML(true);                                  // Set email format to HTML

		$mail->Subject = $subject;
		$mail->Body    = 'Hello '.$found_user['institution_name'].',<br><br>You recently requested to know your password for your '.$query_general_setting['g_organization'].' account. Please find the login details below:<br/><br/> <b>Your Email:</b> ' . htmlspecialchars($found_user['email_address'], ENT_QUOTES).'<br><b>Your Password:</b> ' . htmlspecialchars($found_user['password'], ENT_QUOTES).'<br/><br/>Kind Regards,<br/>'.$query_general_setting['g_organization'].'  Team';
			
		if($mail->send())
		{
			  redirect_to('index.php?forget=1');				
		} 
		else
		{
			redirect_to('index.php?error=error');
		}
	}
	else
	{		
		redirect_to('index.php?mail=1');
	}
}

	


				

			







		
	












		?>