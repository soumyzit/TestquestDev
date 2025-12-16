<?php
include('include/configure.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success="";
$error="";


if (isset($_POST['submit'])) 
   {	 
		if((!isset($_POST['old_pass'])) || (empty($_POST['old_pass']))){
			$error .=  constant('TI_MESSAGE_CHANGEPASSWORD_ERROR_CURRENT_PASSWORD_EMPTY');
		} elseif ((!isset($_POST['new_pass'])) || (empty($_POST['new_pass']))) {
			$error .= constant('TI_MESSAGE_CHANGEPASSWORD_ERROR_NEW_PASSWORD_EMPTY');
		} elseif((!isset($_POST['con_pass'])) || (empty($_POST['con_pass']))) {
			$error .= constant('TI_MESSAGE_CHANGEPASSWORD_ERROR_CONFIRM_PASSWORD_EMPTY');
		} elseif($_POST['new_pass'] != $_POST['con_pass']) {
			$error .= constant('TI_MESSAGE_CHANGEPASSWORD_ERROR_PASSWORD_MATCH');
		 
		}
		else
	    {
			$faculty_id=$_SESSION['faculty_id'];
			$old_pass = $_POST['old_pass'];//demo123!
			$new_pass = $_POST['new_pass'];//123!demo
			$con_pass = $_POST['con_pass'];//123!demo
			
			if ($stmt = $con->prepare('SELECT faculty_id, faculty_name, faculty_email, faculty_password_md5, faculty_password FROM faculty WHERE faculty_id = ?')) 
			{
				$stmt->bind_param('i', $faculty_id);
				$stmt->execute();
				$stmt->store_result();
				$stmt->num_rows;
				if ($stmt->num_rows == 1)
				{
					$stmt->bind_result($faculty_id, $faculty_name, $faculty_email, $faculty_password_md5, $faculty_password);
					$stmt->fetch();

					if(password_verify($old_pass, $faculty_password_md5))
					{
						$stmt = $con->prepare("UPDATE faculty SET faculty_password = ?, faculty_password_md5 = ? WHERE faculty_id = ?");
						$new_pass_hash=password_hash($new_pass, PASSWORD_DEFAULT);

						// Bind the variables to the parameter as strings. 
						$stmt->bind_param("ssi", $new_pass, $new_pass_hash, $faculty_id);

						// Execute the statement.
						
						if($stmt->execute())
						{
							// Close the prepared statement.
							$stmt->close();
							$message_success .=  constant('TI_MESSAGE_CHANGEPASSWORD_SUCCESSFULLY');
							require 'PHPMailerAutoload.php';
							$g_smtp_host_name=$query_general_setting['g_smtp_host_name'];
							$g_smtp_user_name=$query_general_setting['g_smtp_user_name'];
							$g_smtp_password=$query_general_setting['g_smtp_password'];
							$g_smtp_port=$query_general_setting['g_smtp_port'];
							$g_smtp_secure=$query_general_setting['g_smtp_secure'];
							$g_smtp_from_mail=$query_general_setting['g_smtp_from_mail'];
							$g_enable_smtp_authentication=$query_general_setting['g_enable_smtp_authentication'];



							$to =$faculty_email;
							$subject="Password Reset Successfully From "." ".$query_general_setting['g_organization'];
							$mail = new PHPMailer;
							//$mail->SMTPDebug = 3;                               // Enable verbose debug output

							$mail->isSMTP();                                      // Set mailer to use SMTP
							$mail->Host = $g_smtp_host_name;  // Specify main and backup SMTP servers
							$mail->SMTPAuth = $g_enable_smtp_authentication;     // Enable SMTP authentication
							$mail->Username = $g_smtp_user_name;                 // SMTP username
							$mail->Password = $g_smtp_password;                           // SMTP password
							$mail->SMTPSecure = $g_smtp_secure;                           // Enable TLS encryption, `ssl` also accepted
							$mail->Port = $g_smtp_port;                                    // TCP port to connect to

							$mail->setFrom($g_smtp_from_mail, 'Password Reset Successfully Mail from '.$query_general_setting['g_organization']);
							$mail->addAddress($to, $query_general_setting['g_organization']);     // Add a recipient
							//$mail->addAddress('ellen@example.com');               // Name is optional
							$mail->addReplyTo($g_smtp_from_mail, 'Do Not Reply');
							//$mail->addCC('cc@example.com');
							//$mail->addBCC('bcc@example.com');
							//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
							//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
							$mail->isHTML(true);           // Set email format to HTML
							$mail->Subject = $subject;






							$html="";
							$html.='<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
							<html xmlns="http://www.w3.org/1999/xhtml">'; 
							$html.='<head>';
							  $html.='<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />';
							  $html.='<title>Ti Online Examination System</title>';
							  $html.='<style type="text/css"> body {margin: 0; padding: 0; min-width: 100%!important;} img {height: auto;} .content {width: 100%; max-width: 600px;} .header {padding: 10px 30px 20px 30px;}  .innerpadding {padding: 30px 30px 30px 30px;} .borderbottom {border-bottom: 1px solid #ffffff;}  .subhead {font-size: 15px; color: #ffffff; font-family: sans-serif; letter-spacing: 10px;}  .h1, .h2, .bodycopy {color: #153643; font-family: sans-serif;} .h1 {font-size: 33px; line-height: 38px; font-weight: bold;} .h2 {padding: 0 0 15px 0; font-size: 24px; line-height: 28px; font-weight: bold;} .bodycopy {font-size: 16px; line-height: 22px; color:#4573a0;} .bodycopy-1 {font-size: 22px; line-height: 35px; color:#4573a0;text-align:justify;} .button {text-align: center; font-size: 18px; font-family: sans-serif; font-weight: bold; padding: 0 30px 0 30px;} .button a {color: #ffffff; text-decoration: none;} .footer {padding: 20px 30px 15px 30px;}  .footercopy {font-family: sans-serif; font-size: 14px; color: #ffffff;} .footercopy a {color: #ffffff; text-decoration: underline;}  @media only screen and (max-width: 550px), screen and (max-device-width: 550px) {  body[yahoo] .hide {display: none!important;}  body[yahoo] .buttonwrapper {background-color: transparent!important;}  body[yahoo] .button {padding: 0px!important;}  body[yahoo] .button a {background-color: #e05443; padding: 15px 15px 13px!important;}  body[yahoo] .unsubscribe {display: block; margin-top: 20px; padding: 10px 50px; background: #2f3942; border-radius: 5px; text-decoration: none!important; font-weight: bold;}  }  /*@media only screen and (min-device-width: 601px) {    .content {width: 600px !important;}   .col425 {width: 425px!important;}   .col380 {width: 380px!important;}   }*/  </style>';
							$html.='</head>';

							$html.='<body yahoo bgcolor="#f6f8f1">';
								$html.='<table width="100%" bgcolor="#ffffff" border="0" cellpadding="0" cellspacing="0">';
									$html.='<tr>';
										$html.='<td>';      
											$html.='<table bgcolor="#ffffff" class="content" align="center" cellpadding="0" cellspacing="0" border="0">';
												$html.='<tr>';
													$html.='<td bgcolor="#c7d8a7" style="padding: 20px 20px 20px 0;" align="center"><img src="'.$query_general_setting['g_url'].'/images/logo/'.$query_general_setting['g_logo'].'"></td>';	 
												$html.='</tr>';	  
												$html.='<tr>';
													$html.='<td bgcolor="#c7d8a7" class="header">';       
														$html.='<table class="col425" align="left" border="0" cellpadding="0" cellspacing="0" style="width: 100%;">';  
															$html.=' <tr>';
																$html.=' <td height="40">';
																	$html.='<table width="100%" border="0" cellspacing="0" cellpadding="0">';											
																		$html.='<tr>';
																			$html.='<td class="h2" style="padding: 5px 0 0 0;text-align:center">Password Reset Successfully</td>';
																		$html.='</tr>';
																	$html.='</table>';
																$html.='</td>';
															$html.='</tr>';
														$html.='</table>';       
													$html.='</td>';
												$html.='</tr>';
												$html.='<tr>';
													$html.='<td class="innerpadding borderbottom">';
														$html.='<img class="fix" src="'.$query_general_setting['g_url'].'/images/mail/forget.jpg" width="100%" border="0" alt="" />';
													$html.=' </td>';
												$html.=' </tr>';
												$html.='<tr>';
													$html.='<td class="innerpadding borderbottom">';
														$html.='<table width="100%" border="0" cellspacing="0" cellpadding="0">';
														
															$html.=' <tr>';
																$html.='<td class="bodycopy-1">';
																$html.='<table width="100%" border="0" cellspacing="0" cellpadding="0"><tr><td><table width="100%" border="0" cellspacing="0" cellpadding="0"><tr><td><b>Hi '.$faculty_name.',</b></td></tr><tr><td>Congratulations!<br>Your password has been changed successfully.</td></tr><tr><td><b><br><br>Thanks,</b></td></tr><tr><td>'.$query_general_setting['g_organization'].'  Team</td></tr></table></td></tr></table>';
																$html.='</td>';   
															$html.='</tr>';
														$html.='</table>';
													$html.='</td>';
												$html.='</tr>';
												$html.=' <tr>';
													$html.='<td style="padding: 20px 0 20px 20px;" align="center"> ';
														$html.='<table class="buttonwrapper" bgcolor="#e05443" border="0" cellspacing="0" cellpadding="0">';
															$html.='<tr>';
																$html.='<td class="button" height="45"><a href="'.$query_general_setting['g_url'].'/faculty">Login</a></td>';
															$html.='</tr>';
														$html.=' </table>';
													$html.='</td>';
												$html.='</tr>';    
												$html.=' <tr>';
													$html.=' <td class="footer" bgcolor="#44525f">';
														$html.='<table width="100%" border="0" cellspacing="0" cellpadding="0">';
															
															$html.='<tr>';
																$html.=' <td align="center" colspan="2">';
																	$html.='<table border="0" align="center" cellpadding="0" cellspacing="0">';
																		$html.='<tr>';
																			$html.=' <td align="center" style="line-height: 0px;"><img style="display:block; line-height:0px; font-size:0px; border:0px;" src="'.$query_general_setting['g_url'].'/images/mail/icon-social/facebook.png" alt="img" /></td>';
																			$html.='<td width="5"></td>';
																			$html.='<td align="center" style="line-height: 0px;"><img style="display:block; line-height:0px; font-size:0px; border:0px;" src="'.$query_general_setting['g_url'].'/images/mail/icon-social/google-plus.png" alt="img" /></td>';
																			$html.=' <td width="5"></td>';
																			$html.='<td align="center" style="line-height: 0px;"><img style="display:block; line-height:0px; font-size:0px; border:0px;" src="'.$query_general_setting['g_url'].'/images/mail/icon-social/instagram.png" alt="img" /></td>';
																			$html.=' <td width="5"></td>';
																			$html.='<td align="center" style="line-height: 0px;"><img style="display:block; line-height:0px; font-size:0px; border:0px;" src="'.$query_general_setting['g_url'].'/images/mail/icon-social/linkedin.png" alt="img" /></td>';
																			$html.=' <td width="5"></td>';
																			$html.='<td align="center" style="line-height: 0px;"><img style="display:block; line-height:0px; font-size:0px; border:0px;" src="'.$query_general_setting['g_url'].'/images/mail/icon-social/pintrest.png" alt="img" /></td>';
																			$html.=' <td width="5"></td>';
																			$html.='<td align="center" style="line-height: 0px;"><img style="display:block; line-height:0px; font-size:0px; border:0px;" src="'.$query_general_setting['g_url'].'/images/mail/icon-social/tumber.png" alt="img" /></td>';
																			$html.=' <td width="5"></td>';
																			$html.='<td align="center" style="line-height: 0px;"><img style="display:block; line-height:0px; font-size:0px; border:0px;" src="'.$query_general_setting['g_url'].'/images/mail/icon-social/twitter.png" alt="img" /></td>';
																		$html.=' </tr>';
																	$html.='</table>';
																$html.=' </td>';
															$html.='</tr>';
														$html.=' </table>';
													$html.=' </td>';
												$html.=' </tr>';       
											$html.='</table>';
										$html.=' </td>';
									$html.=' </tr>';
								$html.='</table>';
							$html.='</body>';
							$html.='</html>';
							$mail->Body  =$html;
							$mail->send();
							session_destroy();	
							redirect_to('index.php?log=1');
							exit;
						}
					}
					else
					{
						$error .=  Constant('TI_MESSAGE_OLD_PASSWORD_WRONG');
					}
				}
				else
				{
					$error .= constant('TI_MESSAGE_CHANGEPASSWORD_CURRENT_PASSWORD_WRONG');
				}
			}
		}
	} 
	
?>
 <div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="icon-edit"></i>
                         <?php echo constant('TI_MAIN_HEADING_CHANGEPASSWORD');?> </h3>
                    </div>

                </div>
            </div>
        </div>
                       
                    <div class="container-fluid padded">
<div class="box">
	<div class="box-header">
    
		<ul class="nav nav-tabs nav-tabs-left">

			<li class="active">
            	<a href="#list" data-toggle="tab"><i class="icon-lock"></i> 
					<?php echo constant('TI_SUB_HEADING1_CHANGEPASSWORD');?></a></li>
		</ul>
        
	</div>
	<div class="box-content padded">
	<?php include("message.php");?>
		<div class="tab-content">
			<div class="tab-pane box active" id="list" style="padding: 5px">
                <div class="box-content padded">
					<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">
			
		
							 <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CHANGEPASSWORD_CURRENT_PASSWORD');?></label>
                                <div class="controls">
                                    <input type="password" class="validate[required]" name="old_pass" value=""/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CHANGEPASSWORD_NEW_PASSWORD');?></label>
                                <div class="controls">
                                    <input type="password" class="validate[required]" name="new_pass" value=""/>
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CHANGEPASSWORD_CONFIRM_PASSWORD');?></label>
                                <div class="controls">
                                    <input type="password" class="validate[required]" name="con_pass" value=""/>
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_CHANGEPASSWORD_UPDATE_PASSWORD');?></button>
								<input type="hidden" value="Add new user" name="submit">
                            </div>
                        </form>
						                </div>
			</div>
            
	</div>
	</div>
</div>
</div>   
<?php include("copyright.php");?>  
</div>
</div>
</body>

</html>