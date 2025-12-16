<?php
ini_set('session.gc_maxlifetime', '36000');
ini_set('session.gc_probability', 1);
ini_set('session.gc_divisor', 100);
session_start();
//error_reporting (E_ALL ^ E_NOTICE);
$message_success='';
$error ='';
include("../mysql_connection.php");
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));























if(empty($_SESSION['admin_languages_directory']))
{
	include("include/languages/".$query_general_setting['g_language_default_directory']."/".$query_general_setting['g_language_default_directory'].".php");
}
else
{
	include("include/languages/".$_SESSION['admin_languages_directory']."/".$_SESSION['admin_languages_directory'].".php");
}
include("include/function.php");

date_default_timezone_set($query_general_setting["g_timezone"]);
date_default_timezone_get();

if (isset($_POST['submit'])) 
{ 
	$name = isset($_POST['name'])? $_POST['name']: false;	
	$institution_name = isset($_POST['institution_name'])? $_POST['institution_name']: false;	
	$adress = isset($_POST['adress'])? $_POST['adress']: false;	
	$country = isset($_POST['country'])? $_POST['country']: false;	
	$state = isset($_POST['state'])? $_POST['state']: false;
	
	$email_address = isset($_POST['email_address'])? $_POST['email_address']: false;	
	$username = isset($_POST['username'])? $_POST['username']: false;	
	$password = isset($_POST['password'])? $_POST['password']: false;	
	$encrypt_password = isset($_POST['password'])? password_hash($_POST['password'], PASSWORD_DEFAULT): false;
	$registration_date  = 'now()';
	$email_varification=0;
	$status=1;
	$account_number=accountNumber();

	$query_select_student=mysqli_query($con,"SELECT * FROM center where email_address='".$email_address."'");
	if(mysqli_num_rows($query_select_student)>0)
	{
		$error .=constant('TI_REGISTRATION_ERROR_ALLREADY_EXIT');
	}
	else
	{	
		$query_center = "INSERT INTO center (name, institution_name, adress, about_center, country, state, phoneno, email_address, username, password, encrypt_password, registration_date, email_varification, status, account_number, center_language_default_name, center_language_default_code, center_language_default_id, center_language_default_directory, mail_activation, avatar, logo) VALUES('{$name}','{$institution_name}','{$adress}','', '{$country}', '{$state}', '', '{$email_address}', '{$username}', '{$password}', '{$encrypt_password}', now(), '{$email_varification}', '{$status}', '{$account_number}','','','0','','0','','')";
		$result_center=mysqli_query($con,$query_center);	
		$lastinsert_id=mysqli_insert_id($con);
		if($result_center and $lastinsert_id > 0)
		{
			$email=$_POST['email_address'];
			

			$stmt = $con->prepare('SELECT center_id, name, institution_name, email_address, username,    account_number, encrypt_password FROM center WHERE email_address=?');
			$stmt->bind_param('s', $email);
			$stmt->execute(); 
			$stmt->store_result();
			if ($stmt->num_rows ==1)
			{
				$stmt->bind_result($center_id,$name, $institution_name, $email_address, $username, $account_number, $encrypt_password);
				$stmt->fetch();
				if(password_verify($password, $encrypt_password))
				{
									
					$query_update_center=mysqli_query($con,"update center set center_language_default_name ='".$query_general_setting['g_language_default_name']."', center_language_default_code ='".$query_general_setting['g_language_default_code']."', center_language_default_id ='".$query_general_setting['g_language_default_id']."', center_language_default_directory ='".$query_general_setting['g_language_default_directory']."' where center_id='".$lastinsert_id."'");


					
					$message_html="";

					require 'PHPMailerAutoload.php';
					$g_smtp_host_name=$query_general_setting['g_smtp_host_name'];
					$g_smtp_user_name=$query_general_setting['g_smtp_user_name'];
					$g_smtp_password=$query_general_setting['g_smtp_password'];
					$g_smtp_port=$query_general_setting['g_smtp_port'];
					$g_smtp_secure=$query_general_setting['g_smtp_secure'];
					$g_smtp_from_mail=$query_general_setting['g_smtp_from_mail'];	
					$g_enable_smtp_authentication=$query_general_setting['g_enable_smtp_authentication'];
					$to =$email_address;
					
					$subject=$query_general_setting['g_organization']." "." Email confirmation";
					$mail = new PHPMailer;
					//$mail->SMTPDebug = 3;  // Enable verbose debug output

					$mail->isSMTP();   // Set mailer to use SMTP
					$mail->Host = $g_smtp_host_name;  // Specify main and backup SMTP servers
					$mail->SMTPAuth =$g_enable_smtp_authentication;  // Enable SMTP authentication
					$mail->Username = $g_smtp_user_name;        // SMTP username
					$mail->Password = $g_smtp_password;    // SMTP password
					$mail->SMTPSecure = $g_smtp_secure;   // Enable TLS encryption, `ssl` also accepted
					$mail->Port = $g_smtp_port;            // TCP port to connect to

					$mail->setFrom($g_smtp_from_mail, $query_general_setting['g_organization']);
					$mail->addAddress($to, $query_general_setting['g_organization']);     // Add a recipient
					//$mail->addAddress('ellen@example.com');               // Name is optional
					$mail->addReplyTo($g_smtp_from_mail, 'Do Not Reply');
					//$mail->addCC('cc@example.com');
					//$mail->addBCC('bcc@example.com');

					//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
					//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
					$mail->isHTML(true);                                  // Set email format to HTML

					$mail->Subject = $subject;





					//$mail->Body='<b>Hello '.$institution_name.'</b>,<br><br>Thank you for registring at '.$query_general_setting['g_organization'].'. Your account is created and must be activated before can use it.<br/> To activate the account click on the following link or copy-paste it in your browser.<br/><br/><a href="'.$query_general_setting['g_url'].'/center/mailconfirm.php?task=registration.active&token='.$lastinsert_id.'">'.$query_general_setting['g_url'].'/center/mailconfirm.php?task=registration.active&token='.$lastinsert_id.'</a> <br/><br/>After activation you may login to '.$query_general_setting['g_url'].'/center/'.' using the following<br><br> <b>Email:</b>'. htmlspecialchars($email_address, ENT_QUOTES).'<br><b> Password:</b> ' . htmlspecialchars($password, ENT_QUOTES).'<br/><br/><br/>Kind Regards,<br/>'.$query_general_setting['g_organization'];
					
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
																	$html.='<td class="h2" style="padding: 5px 0 0 0;text-align:center">Email Confirmation</td>';
																$html.='</tr>';
															$html.='</table>';
														$html.='</td>';
													$html.='</tr>';
												$html.='</table>';       
											$html.='</td>';
										$html.='</tr>';
										$html.='<tr>';
											$html.='<td class="innerpadding borderbottom">';
												$html.='<img class="fix" src="'.$query_general_setting['g_url'].'/images/mail/mailconfirmation.png" width="100%" border="0" alt="" />';
											$html.=' </td>';
										$html.=' </tr>';
										$html.='<tr>';
											$html.='<td class="innerpadding borderbottom">';
												$html.='<table width="100%" border="0" cellspacing="0" cellpadding="0">';
												
													$html.=' <tr>';
														$html.='<td class="bodycopy-1">';
															$html.='<table width="100%" border="0" cellspacing="0" cellpadding="0"><tr><td><table width="100%" border="0" cellspacing="0" cellpadding="0"><tr><td><b>Hi '.$name.',</b></td></tr><tr><td>Thank you for registring at '.$query_general_setting['g_organization'].'. Your account is created and must be activated before can use it.<br/> To activate the account click on the following link or click below Button or copy-paste it in your browser <br/><br/><a href="'.$query_general_setting['g_url'].'/center/mailconfirm.php?task=registration.active&token='.$lastinsert_id.'">'.$query_general_setting['g_url'].'/center/mailconfirm.php?task=registration.active&token='.$lastinsert_id.'</a><br/><br/></td></tr><tr><td align="center" style="font-size:20px;font-weight:strong;text-align:center">OR</td></tr><tr><td style="padding: 20px 0 20px 20px;text-align:center" align="center"><table class="buttonwrapper" bgcolor="#e05443" border="0" cellspacing="0" cellpadding="0"><tr><td class="button" height="45" style="text-align:center"><a href="'.$query_general_setting['g_url'].'/center/mailconfirm.php?task=registration.active&token='.$lastinsert_id.'">Click Here</a></td></tr></table></td></tr><tr><td>After activation you may login to '.$query_general_setting['g_url'].'/center/'.' using the following</td></tr><tr><td><b>Your Email:</b> '. htmlspecialchars($email_address, ENT_QUOTES).'</td></tr><tr><td><b>Your Password:</b> ' . htmlspecialchars($password, ENT_QUOTES).'</td></tr><tr><td><b><br><br>Thanks,</b></td></tr><tr><td>'.$query_general_setting['g_organization'].'  Team</td></tr></table></td></tr></table>';
														$html.='</td>';   
													$html.='</tr>';
												$html.='</table>';
											$html.='</td>';
										$html.='</tr>';
										$html.=' <tr>';
											$html.='<td style="padding: 20px 0 20px 20px;" align="center"> ';
												$html.='<table class="buttonwrapper" bgcolor="#e05443" border="0" cellspacing="0" cellpadding="0">';
													$html.='<tr>';
														$html.='<td class="button" height="45"><a href="'.$query_general_setting['g_url'].'/admin">Login</a></td>';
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
					if($mail->send())
					{
						redirect_to('registration-message.php?token='.$lastinsert_id); 			
					} 
					else
					{
						$error .= constant('TI_CENTER_REGISTRATION_MAIL_MYSQL_ERROR');
						
					}	
				}
			}
		}
		else
		{
			$error .= constant('TI_REGISTRATION_SUCCESSFULLY_MYSQL_ERROR');
		}
	}

}

if($query_general_setting['front_center_register_status']==1){?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
	<head>
		<meta name="viewport" content="width=device-width, maximum-scale=1, initial-scale=1, user-scalable=0">
		<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
		<meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
		<?php echo favicon();?>
		<link rel="manifest" href="../favicon/manifest.json">
		<meta name="msapplication-TileColor" content="#ffffff">
		<meta name="msapplication-TileImage" content="../favicon/ms-icon-144x144.png">
		<meta name="theme-color" content="#ffffff">

		<link rel="stylesheet" href="css/centerfont.css">
		<link href="css/jquery/jquery-ui-1.10.3.custom.css" media="screen" rel="stylesheet" type="text/css" />
		<link href="css/center.css" media="screen" rel="stylesheet" type="text/css" />
		<!--[if lt IE 9]>
		<script src="js/html5shiv.js" type="text/javascript"></script>
		<script src="js/excanvas.js" type="text/javascript"></script>
		<![endif]-->
		<script src="../js/textusintentio.js" type="text/javascript"></script>	
		<title><?php echo $query_general_setting['g_title'];?></title>
		<meta name="description" content="<?php echo $query_general_setting['g_description'];?>">
		<meta name="keywords" content="<?php echo $query_general_setting['g_keywords'];?>">	
		<?php echo add_my_google_analytics($query_general_setting['g_google_analytics']);?>
		<script src="admin/ckeditor/ckeditor.js"></script>
		<link rel="ckeditor/samples/stylesheet" href="sample.css">
		<script>
		// Remove advanced tabs for all editors.
		CKEDITOR.config.removeDialogTabs = 'image:advanced;link:advanced;flash:advanced;creatediv:advanced;editdiv:advanced';
		</script>	
		<link rel="stylesheet" media="all" type="text/css" href="../js/timepicker/jquery-ui.css" />
		<script type="text/javascript" src="../js/timepicker/jquery-ui.min.js"></script>
		<script type="text/javascript" src="../js/timepicker/jquery-ui-timepicker-addon.js"></script>
		<script type="text/javascript">
			$(document).ready(function() {
				$('#Loading').hide();    
			});

			function check_username(){
				var username = $("#username_check").val();
				if(username.length > 2){
					$('#Loading').show();
					$.post("check_username_availablity.php", {
						username: $('#username_check').val(),
					}, function(response){
						$('#Info').fadeOut();
						 $('#Loading').hide();
						setTimeout("finishAjax('Info', '"+escape(response)+"')", 450);
					});
					return false;
				}
			}

			function finishAjax(id, response){
			 
			  $('#'+id).html(unescape(response));
			  $('#'+id).fadeIn(1000);
			} 
		</script>
		<script>
		 function getXMLHTTP() { 
				var xmlhttp=false;	
				try{
					xmlhttp=new XMLHttpRequest();
				}
				catch(e)	{		
					try{			
						xmlhttp= new ActiveXObject("Microsoft.XMLHTTP");
					}
					catch(e){
						try{
						xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
						}
						catch(e1){
							xmlhttp=false;
						}
					}
				}
					
				return xmlhttp;
			}
			
			function getState(country_id) {		
				
				var strURL="state_find.php?country_id="+country_id;
				var req = getXMLHTTP();
				
				if (req) {
					
					req.onreadystatechange = function() {
						if (req.readyState == 4) {
							// only if "OK"
							if (req.status == 200) {						
								document.getElementById('statediv').innerHTML=req.responseText;						
							} else {
								alert("There was a problem while using XMLHTTP:\n" + req.statusText);
							}
						}				
					}			
					
					req.open("GET", strURL, true);
					req.send(null);
				}		
			}
			
		</script>  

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

		<style>
			.bg-40 {
			background-image: url("../images/img/sr.png");}
			.header--dark {
			background-color: #0; }
		</style>
</head>

<body class="bg-40 header--dark">
	<div id="main_body">
		<div class="navbar navbar-top navbar-inverse">
			<div class="navbar-inner">
				<div class="container-fluid">
					<a class="brand" href="index.php"><?php echo $query_general_setting['g_organization'];?></a>		
					<ul class="nav pull-right">
						<li class="toggle-primary-sidebar hidden-desktop" data-toggle="collapse" data-target=".nav-collapse-primary"><button type="button" class="btn btn-navbar"><i class="icon-th-list"></i></button></li>
						<li class="hidden-desktop" data-toggle="collapse" data-target=".nav-collapse-top"><button type="button" class="btn btn-navbar"><i class="icon-align-justify"></i></button></li>
					</ul>
					<div class="nav-collapse nav-collapse-top collapse">							
						<ul class="nav pull-right">
							<li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown"><?php echo constant("TI_LOGIN_HEADER_SELECT_SECTION");?><b class="caret"></b></a>                           
								<ul class="dropdown-menu">
									<li><a href="../index.php"><?php echo constant('TI_HEADER_DROPDOWN_HEADER_HOME');?></a></li> 
									<li><a href="../student/index.php"><?php echo constant("TI_HEADER_DROPDOWN_HEADER_STUDENT");?></a></li>  
									<li><a href="index.php"><?php echo constant("TI_HEADER_DROPDOWN_HEADER_CENTER");?></a></li>
									<li><a href="../faculty/index.php"><?php echo constant("TI_HEADER_DROPDOWN_HEADER_FACULTY");?></a></li>
									<li><a href="../admin/index.php"><?php echo constant("TI_HEADER_DROPDOWN_HEADER_ADMIN");?></a></li>
								</ul>                       
							</li>
						</ul>
						<ul class="nav pull-right">
							<li class="dropdown">
							<a href="#" ><i class="icon-building"></i><?php echo constant('TI_SUB_HEADING1_REGISTRATION');?> </a>
							</li>
						</ul>
						
					</div>
				</div>
			</div>
		</div> 
		<!-- end main header -->
		<div class="container">
			<div>
				<div style="margin-top:10px">
					<div class="">
						<div class="container-fluid padded">
							<div class="box">									
								<div class="box-header">
									<ul class="nav nav-tabs nav-tabs-left">									
										<li class="active"><a href="#add" data-toggle="tab"><i class="icon-building"></i><?php echo constant('TI_SUB_HEADING1_REGISTRATION');?></a></li>
									</ul>				
								</div>
								<div class="box-content padded">
									<div class="tab-content">  	
										<div class="tab-pane active" id="add" style="padding: 5px">
											<div class="box-content">											
<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">
	<div class="padded">                   
		<div class="control-group">
			<label class="control-label">Director Name</label>
			<div class="controls">					
			   <input type="text" name="name" placeholder="Director Name" class="validate[required]">
			</div>
		</div>
	</div>
	<div class="padded">       
		<div class="control-group">
			<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_NAME_OF_INSTITUTION');?></label>
			<div class="controls">						
			<input type="text" class="validate[required]" name="institution_name"/>						
			</div>
		</div>
	</div>
	<div class="padded">   
		<div class="control-group">
			<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_ADDRESS');?></label>
			<div class="controls">
				<div class="box closable-chat-box">
					<div class="box-content">
						<div class="chat-message-box">
							<textarea name="adress" id="ttt" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_REGISTRATION_ADDRESS');?>" class="validate[required]"></textarea>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="padded">                   
		<div class="control-group">
			<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_COUNTRY');?></label>
			<div class="controls">
				<?php 
				$query_country=mysqli_query($con,"select * from country where status=1");
				?>
				<select name="country" onChange="getState(this.value)"  class="validate[required]">
				<option value=""><?php echo constant('TI_REGISTRATION_LABEL_COUNTRY_OPTION');?></option>
				<?php
				while($res_country=mysqli_fetch_array($query_country))
				{
				?>
				<option value="<?php echo $res_country['country_id'];?>"><?php echo $res_country['name']; ?></option>
				<?php
				}
				?>
				</select>
			</div>
		</div>
	</div>
	<div class="padded">                   
		<div class="control-group">
			<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_COUNTY_STATE');?></label>
			<div class="controls" id="statediv">
				<select name="state"  class="validate[required]">
				<option value=""><?php echo constant('TI_REGISTRATION_LABEL_COUNTY_STATE_OPTION');?></option>
				</select>
			</div>
		</div>
	</div>
	<div class="padded">                   
		<div class="control-group">
			<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_EMAIL_ADDRES');?></label>
			<div class="controls">
				<input type="text" class="validate[required,custom[email]]" name="email_address"/>
			</div>
		</div>
	</div>
	<!--<div class="padded">                   
		<div class="control-group">
			<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_USERNAME');?></label>
			<div class="controls">
			<div id="Info"></div>									
			   <input type="text" name="username" value="" class="validate[required,minSize[8]]" onblur="return check_username();" id="username_check"/><span id="Loading"><img src="img/loader.gif" alt="" /></span>
			</div>
		</div>
	</div>-->
	<div class="padded">                   
		<div class="control-group">
			<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_PASSWORD');?></label>
			<div class="controls">
				<input type="password" name="password" class="validate[required]" />
			</div>
		</div>
	</div>
	<div class="form-actions">
		<button type="submit" class="btn btn-gray"><?php echo constant('TI_REGISTRATION_BUTTON_SIGNUP');?></button>
		<input type="hidden" value="Add new center" name="submit">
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
			</div>
		</div>
	</div>
</body> 
</html>
<?php } ?>