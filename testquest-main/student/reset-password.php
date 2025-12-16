<?php 
include('include/configure.php');
if(isset($_SESSION['account_number']) and isset($_SESSION['student_id']))
{?>
<script>window.location = "home.php";</script>
<?php }

$message_success='';
$error='';

if(isset($_POST['token']) and !empty($_POST['token']) and strlen($_POST['token'])==100 and !empty($_POST['change_password_type']))
{	
	$Password=isset($_POST['password'])? mysqli_real_escape_string($con,trim($_POST['password'])): false;
	$token=$_POST['token'];

	if ((!isset($Password)) || (empty($Password))) {
		$error .= 'Please enter New password.';
	}
	else
	{
		$stmt = $con->prepare('SELECT student_id, email_address FROM student_password_resets WHERE token = ? and password_resets_date=?  ORDER BY id DESC LIMIT 1');
		$CurrentDate=date("Y-m-d");
		// Bind parameters (s = string, i = int, b = blob, etc), hash the password using the PHP password_hash function.
		$stmt->bind_param('ss', $token, $CurrentDate);
		$stmt->execute(); 
		$stmt->store_result();
		if ($stmt->num_rows ==1)
		{
			$stmt->bind_result($student_id, $email_address);
			$stmt->fetch();	
			
			$encrypt_password = isset($Password)? password_hash($Password, PASSWORD_DEFAULT): false;

			mysqli_query($con, "UPDATE student SET password='".$Password."', encrypt_password='".$encrypt_password."' WHERE email_address='".$email_address."' and student_id='".$student_id."'");// Update admin table
			
			mysqli_query($con, "DELETE FROM student_password_resets where student_id='".$student_id."'");// Delete records form password resets

			$studenResult=mysqli_fetch_array(mysqli_query($con, "SELECT student_id, first_name, email_address, status, mail_activation FROM student WHERE student_id = '".$student_id."'"));

			

			require 'PHPMailerAutoload.php';
			$g_smtp_host_name=$query_general_setting['g_smtp_host_name'];
			$g_smtp_user_name=$query_general_setting['g_smtp_user_name'];
			$g_smtp_password=$query_general_setting['g_smtp_password'];
			$g_smtp_port=$query_general_setting['g_smtp_port'];
			$g_smtp_secure=$query_general_setting['g_smtp_secure'];
			$g_smtp_from_mail=$query_general_setting['g_smtp_from_mail'];
			$g_enable_smtp_authentication=$query_general_setting['g_enable_smtp_authentication'];

			$to =$email_address;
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
												$html.='<table width="100%" border="0" cellspacing="0" cellpadding="0"><tr><td><table width="100%" border="0" cellspacing="0" cellpadding="0"><tr><td><b>Hi '.$studenResult['first_name'].',</b></td></tr><tr><td>Congratulations!<br>Your password has been changed successfully.</td></tr><tr><td><b><br><br>Thanks,</b></td></tr><tr><td>'.$query_general_setting['g_organization'].'  Team</td></tr></table></td></tr></table>';
												$html.='</td>';   
											$html.='</tr>';
										$html.='</table>';
									$html.='</td>';
								$html.='</tr>';
								$html.=' <tr>';
									$html.='<td style="padding: 20px 0 20px 20px;" align="center"> ';
										$html.='<table class="buttonwrapper" bgcolor="#e05443" border="0" cellspacing="0" cellpadding="0">';
											$html.='<tr>';
												$html.='<td class="button" height="45"><a href="'.$query_general_setting['g_url'].'/student">Login</a></td>';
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



			redirect_to('index.php');
		}
	}
}


?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html>
	<head>
		<meta name="viewport" content="width=device-width, maximum-scale=1, initial-scale=1, user-scalable=0">
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
		<meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
		<?php echo favicon();?>		
		<link rel="stylesheet" href="../css/entypo.css" rel="stylesheet">
		<link rel="stylesheet" href="css/studentfont.css">
		<link href="css/jquery/jquery-ui-1.10.3.custom.css" media="screen" rel="stylesheet" type="text/css" /> 
		<link href="css/student.css" media="screen" rel="stylesheet" type="text/css" />
		<!--[if lt IE 9]>
		<script src="../js/html5shiv.js" type="text/javascript"></script>
		<script src="../js/excanvas.js" type="text/javascript"></script>
		<![endif]-->
		<script src="../js/textusintentio.js" type="text/javascript"></script>
		<title><?php echo $query_general_setting['g_title'];?></title>
		<meta name="description" content="<?php echo $query_general_setting['g_description'];?>">
		<meta name="keywords" content="<?php echo $query_general_setting['g_keywords'];?>">
		<?php echo add_my_google_analytics($query_general_setting['g_google_analytics']);?>
		<script type="text/javascript">
		$(document).ready(function () {
		$("#showHide").click(function () {
			if ($("#password").attr("type")=="password") {
				$("#password").attr("type", "text");
			}
			else{
				$("#password").attr("type", "password");
			}

		});
		});
		</script>
		<link rel="stylesheet" type="text/css" href="../css/all.css">









	</head>
	<body class="bg-40">
        <div id="main_body">
			<div class="navbar navbar-top navbar-inverse">
                <div class="navbar-inner">
                    <div class="container-fluid">                        
                        <a class="brand" href="#"><?php echo $query_general_setting['g_organization'];?></a> 
						 <ul class="nav pull-right">
                            <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown"><?php echo constant("TI_LOGIN_HEADER_SELECT_SECTION");?><b class="caret"></b></a>                           
                                <ul class="dropdown-menu">
								<li><a href="../index.php"><?php echo constant('TI_HEADER_DROPDOWN_HEADER_HOME');?></a></li> 
                                <li><a href="index.php"><?php echo constant("TI_POPUP_LOGIN_HEADER_STUDENT");?></a></li>  
								<li><a href="../center/index.php"><?php echo constant("TI_POPUP_LOGIN_HEADER_CENTER");?></a></li> 
								<li><a href="../faculty/index.php"><?php echo constant("TI_HEADER_DROPDOWN_HEADER_FACULTY");?></a></li>
								<li><a href="../admin/index.php"><?php echo constant("TI_POPUP_LOGIN_HEADER_ADMIN");?></a></li>  
                                </ul>                            
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="container">
                <div class="span4 offset4">
                    <div class="padded" style="margin-top:10px">
                        <center>
							<?php
							if($query_general_setting['g_logo']!="")
							{
							?>	
							
							<img src="../images/logo/<?php echo $query_general_setting['g_logo'];?>"  > 
							<?php }else{?>

							<img src="../images/logo/defaultlogo/your-logo.png"/>
							<?php 
							}
							?>
							
                        </center> 
						<center>						
							<img src="../images/panel/student.png"> 							
                        </center> 
						<?php
							if($message_success!="")
							{?>

							<script>
							$(document).ready(function() {
							function ask()
							{
							Growl.info({title:"<?php echo $message_success;?>",text:" "});
							}
							setTimeout(ask, 500);
							});
							</script>
							<?php }
							if($error!="")
							{?>

							<script>
							$(document).ready(function() {
							function ask()
							{
							Growl.info({title:"<?php echo $error;?>",text:" "});
							}
							setTimeout(ask, 500);
							});
							</script>
							<?php }?>
							<aside id="sticky-social">
							<ul>
							<?php $query_social=mysqli_query($con,"select * from social_icon where social_status=1");
							  while($result_social=mysqli_fetch_array($query_social))
							  {
								  if($result_social['social_url']!='')
									{
							?>
								<li><a href="<?php echo $result_social['social_url']?>" class="<?php echo $result_social['social_class']?>" target="_blank"></a></li>
							<?php } }?>

							</ul>
							</aside>
                        <div class="login box" style="margin-top: 10px;">
                            <div class="box-header">
                                <span class="title"><?php echo 'Reset Your Password';?></span>
                            </div>


                            <div class="box-content padded">                            
                                <form  action="reset-password.php?token=<?php echo $_REQUEST['token']?>" method="post" accept-charset="utf-8" class="separate-sections">
								<input type="hidden" name="change_password_type" value="changepassword" />
								<input type="hidden" name="token" value="<?php echo $_REQUEST['token']?>" />
									<center>
                                        <div style="height:100px; margin-top:10px">
                                            <div id="avatar" class="avatar ">                                <i class="fas fa-user-graduate icon-7x" style="color:#34495E;"></i> 
											
                                            </div>
                                        </div>                            
                                    </center>                                   
                                    <div class="input-prepend">
                                        <span class="add-on" href="#">
                                        <i class="fas fa-key"></i>
                                        </span>
                                        <input name="password" type="password" placeholder="New Password">										
                                    </div>                                    
									 
							
                                    <div class="row-fluid">
                                        <div class="span12">
										<a href="index.php" class="d-block small"><?php echo constant("TI_MAIN_FORGOT_PASSWORD_SIGN_LINK");?></a>
										</div>
                                    </div>
                                    <div class="row-fluid">                                        
                                        <div class="span12">
                                             <input type="submit" class="btn btn-gray btn-block "  value="<?php echo constant("TI_MAIN_FORGOT_PASSWORD_SUBMIT_BUTTON");?>"/> 				
                                        </div>
									</div>									
                                </form>
							</div>
                        </div>
                        <hr />
                       <?php include("copyright.php");?>
                    </div>
                </div>
            </div>
        </div>    
      </body>
</html>