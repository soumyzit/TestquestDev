<?php
ini_set('session.gc_maxlifetime', '36000');
session_start();
//error_reporting (E_ALL ^ E_NOTICE);
include("../mysql_connection.php");
$message_success='';
$error='';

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

if (isset($_POST['token'])) 
{ 
	$query=mysqli_query($con,"SELECT * FROM center WHERE center_id=".$_POST['token']." and mail_activation=0");
	
	$found_user = mysqli_fetch_array($query);
	if($found_user['mail_activation']==1)
	{
		$message_success.=constant('TI_STUDENT_REGISTRATION_ACCOUNT_ALLREADY_ACTIVE'); 	
	}
	else
	{

		$first_name = $found_user['institution_name'];	

		$message_html="";
		require 'PHPMailerAutoload.php';
		$g_smtp_host_name=$query_general_setting['g_smtp_host_name'];
		$g_smtp_user_name=$query_general_setting['g_smtp_user_name'];
		$g_smtp_password=$query_general_setting['g_smtp_password'];
		$g_smtp_port=$query_general_setting['g_smtp_port'];
		$g_smtp_secure=$query_general_setting['g_smtp_secure'];
		$g_smtp_from_mail=$query_general_setting['g_smtp_from_mail'];	
		$g_enable_smtp_authentication=$query_general_setting['g_enable_smtp_authentication'];
		$to =$found_user['email_address'];
		$subject="Account details for center at "." ".$query_general_setting['g_organization'];
		$mail = new PHPMailer;
		//$mail->SMTPDebug = 3;                               // Enable verbose debug output

		$mail->isSMTP();                                      // Set mailer to use SMTP
		$mail->Host = $g_smtp_host_name;  // Specify main and backup SMTP servers
		$mail->SMTPAuth = $g_enable_smtp_authentication;                               // Enable SMTP authentication
		$mail->Username = $g_smtp_user_name;                 // SMTP username
		$mail->Password = $g_smtp_password;                           // SMTP password
		$mail->SMTPSecure = $g_smtp_secure;                           // Enable TLS encryption, `ssl` also accepted
		$mail->Port = $g_smtp_port;                                    // TCP port to connect to

		$mail->setFrom($g_smtp_from_mail, $query_general_setting['g_organization']);
		$mail->addAddress($to,  $query_general_setting['g_organization']);     // Add a recipient
		//$mail->addAddress('ellen@example.com');               // Name is optional
		$mail->addReplyTo($g_smtp_from_mail, 'Do Not Reply');
		//$mail->addCC('cc@example.com');
		//$mail->addBCC('bcc@example.com');

		//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
		//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
		$mail->isHTML(true);                                  // Set email format to HTML

		$mail->Subject = $subject;
		$mail->Body='<b>Hello '.$first_name.'</b>,<br><br>Thank you for registring at TiOnlineExaminationSystem. Your account is created and must be ativated before can use it.<br/> To activated the account click on the following link or copy-paste it in your browser.<br/><br/><a href="'.$query_general_setting['g_url'].'/center/mailconfirm.php?task=registration.active&token='.$_POST['token'].'">'.$query_general_setting['g_url'].'/center/mailconfirm.php?task=registration.active&token='.$_POST['token'].'</a> <br/><br/>After activation you may login to '.$query_general_setting['g_url'].'/center/'.' using the following<br><br> <b>Email:</b>'. htmlspecialchars($found_user['email_address'], ENT_QUOTES).'<br><b> Password:</b> ' . htmlspecialchars($found_user['password'], ENT_QUOTES).'<br/><br/><br/>Kind Regards,<br/>'.$query_general_setting['g_organization'];	

		if($mail->send())
		{
			$message_success=constant('TI_CENTER_REGISTRATION_MAIL_SEND_SUCCESS'); 	
		} 
		else
		{
			$error .= constant('TI_CENTER_REGISTRATION_MAIL_RESEND_ERROR');		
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
		<link rel="apple-touch-icon" sizes="57x57" href="../favicon/apple-icon-57x57.png">
		<link rel="apple-touch-icon" sizes="60x60" href="../favicon/apple-icon-60x60.png">
		<link rel="apple-touch-icon" sizes="72x72" href="../favicon/apple-icon-72x72.png">
		<link rel="apple-touch-icon" sizes="76x76" href="../favicon/apple-icon-76x76.png">
		<link rel="apple-touch-icon" sizes="114x114" href="../favicon/apple-icon-114x114.png">
		<link rel="apple-touch-icon" sizes="120x120" href="../favicon/apple-icon-120x120.png">
		<link rel="apple-touch-icon" sizes="144x144" href="../favicon/apple-icon-144x144.png">
		<link rel="apple-touch-icon" sizes="152x152" href="../favicon/apple-icon-152x152.png">
		<link rel="apple-touch-icon" sizes="180x180" href="../favicon/apple-icon-180x180.png">
		<link rel="icon" type="image/png" sizes="192x192"  href="../favicon/android-icon-192x192.png">
		<link rel="icon" type="image/png" sizes="32x32" href="../favicon/favicon-32x32.png">
		<link rel="icon" type="image/png" sizes="96x96" href="../favicon/favicon-96x96.png">
		<link rel="icon" type="image/png" sizes="16x16" href="../favicon/favicon-16x16.png">
		<link rel="manifest" href="../favicon/manifest.json">
		<meta name="msapplication-TileColor" content="#ffffff">
		<meta name="msapplication-TileImage" content="../favicon/ms-icon-144x144.png">
		<meta name="msapplication-TileColor" content="#da532c">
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


	</head>

	<body class="bg-41">
		<div id="main_body">
			<div class="navbar navbar-top navbar-inverse">
				<div class="navbar-inner">
					<div class="container-fluid">
						<a class="brand" href="indix.php"><?php echo $query_general_setting['g_organization'];?></a>		
						<ul class="nav pull-right">
							<li class="toggle-primary-sidebar hidden-desktop" data-toggle="collapse" data-target=".nav-collapse-primary"><button type="button" class="btn btn-navbar"><i class="icon-th-list"></i></button></li>
							<li class="hidden-desktop" data-toggle="collapse" data-target=".nav-collapse-top"><button type="button" class="btn btn-navbar"><i class="icon-align-justify"></i></button></li>
						</ul>
						<div class="nav-collapse nav-collapse-top collapse">							
							<ul class="nav pull-right">
								<li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown"><?php echo constant("TI_LOGIN_HEADER_SELECT_SECTION");?><b class="caret"></b></a>                           
									<ul class="dropdown-menu">
										<li><a href="../index.php"><?php echo constant('TI_HEADER_DROPDOWN_HEADER_HOME');?></a></li> 
										<li><a href="index.php"><?php echo constant("TI_HEADER_DROPDOWN_HEADER_STUDENT");?></a></li>  
										<li><a href="../center/index.php"><?php echo constant("TI_HEADER_DROPDOWN_HEADER_CENTER");?></a></li>
										<li><a href="../admin/index.php"><?php echo constant("TI_HEADER_DROPDOWN_HEADER_ADMIN");?></a></li>
									</ul>                            
								</li>
							</ul>
							<ul class="nav pull-right">
								<li class="dropdown">
								<a href="#" ><i class="icon-building"></i>&nbsp;<?php echo constant('TI_SUB_HEADING1_REGISTRATION');?> </a>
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
											<li class="active"><a href="#add" data-toggle="tab"><i class="icon-building"></i>&nbsp;<?php echo constant('TI_SUB_HEADING1_REGISTRATION');?></a></li>
										</ul>				
									</div>
									<div class="box-content padded">
										<div class="tab-content">  									
											<div class="tab-pane active" id="add" style="padding: 5px">
												<div class="box-content">
													
		<form action="registration-message.php?token=<?php echo $_GET['token']?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">

<?php echo constant('TI_CENTER_REGISTRATION_MAIL_CONFIRM');?>

<div class="form-actions">
	<button type="submit" class="btn btn-gray"><?php echo constant('TI_CENTER_REGISTRATION_BUTTON_RESEND');?></button>
	<input type="hidden" value="<?php echo $_GET['token'];?>" name="token">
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