<?php
include("mysql_connection.php");
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));

if(isset($_POST['email']) and isset($_POST['name']) and isset($_POST['subject']) and isset($_POST['phone']) and isset($_POST['message']))
{
	$query_contact_us=mysqli_fetch_array(mysqli_query($con,"select * from contact_us where con_id=1"));

	$message_html="";
	require 'PHPMailerAutoload.php';
	$g_smtp_host_name=$query_general_setting['g_smtp_host_name'];
	$g_smtp_user_name=$query_general_setting['g_smtp_user_name'];
	$g_smtp_password=$query_general_setting['g_smtp_password'];
	$g_smtp_port=$query_general_setting['g_smtp_port'];
	$g_smtp_secure=$query_general_setting['g_smtp_secure'];
	$g_smtp_from_mail=$query_general_setting['g_smtp_from_mail'];	
	$g_enable_smtp_authentication=$query_general_setting['g_enable_smtp_authentication'];
			
	$to =$query_contact_us['con_email'];
	$subject=$_POST['subject'];
	$mail = new PHPMailer;
	//$mail->SMTPDebug = 3;                               // Enable verbose debug output

	$mail->isSMTP();                                      // Set mailer to use SMTP
	$mail->Host = $g_smtp_host_name;  // Specify main and backup SMTP servers
	$mail->SMTPAuth = $g_enable_smtp_authentication;                               // Enable SMTP authentication
	$mail->Username = $g_smtp_user_name;                 // SMTP username
	$mail->Password = $g_smtp_password;                           // SMTP password
	$mail->SMTPSecure = $g_smtp_secure;                           // Enable TLS encryption, `ssl` also accepted
	$mail->Port = $g_smtp_port;                                    // TCP port to connect to

	$mail->setFrom($g_smtp_from_mail,'Thanks for your Query '.$query_general_setting['g_organization']);
	$mail->addAddress($to, $query_general_setting['g_organization']);     // Add a recipient
	//$mail->addAddress('ellen@example.com');               // Name is optional				
	$mail->addReplyTo($_POST['email'], $_POST['name']);
	//$mail->addCC('cc@example.com');
	//$mail->addBCC('bcc@example.com');

	//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
	//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
	$mail->isHTML(true);                                  // Set email format to HTML

	$mail->Subject = $subject;
	$mail->Body='<b>Hello Admin</b><br/><b>Name:&nbsp;</b>'.$_POST['name'].'<br/><b>Email:&nbsp;</b>'.$_POST['email'].'<br/><b>Subject:&nbsp;</b>'.$_POST['subject'].'<br/><b>Phone:&nbsp;</b>'.$_POST['phone'].'<br/><b>Message:&nbsp;</b>'.$_POST['message'].'<br/>';	
	$mail->send();
	
}
?>