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



if (isset($_GET['token'])) 
{ 



	$query_select_student=mysqli_query($con,"SELECT * FROM student where student_id='".$_GET['token']."'");
	if(mysqli_num_rows($query_select_student)>0)
	{
		$found_user = mysqli_fetch_array($query_select_student);
		if($found_user['mail_activation']==0)
		{
			$query_update=mysqli_query($con,"update student set mail_activation=1 where student_id='".$_GET['token']."'");
			$message_success.=constant("TI_STUDENT_REGISTRATION_ACCOUNT_ACTIV");
		}
		else
		{
			$message_success.=constant("TI_STUDENT_REGISTRATION_ACCOUNT_ALLREADY_ACTIVE");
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
		<link rel="apple-touch-icon" sizes="180x180" href="../favicon/apple-touch-icon.png">
		<link rel="icon" type="image/png" sizes="32x32" href="../favicon/favicon-32x32.png">
		<link rel="icon" type="image/png" sizes="16x16" href="../favicon/favicon-16x16.png">
		<link rel="manifest" href="../favicon/site.webmanifest">
		<link rel="mask-icon" href="../favicon/safari-pinned-tab.svg" color="#5bbad5">
		<meta name="msapplication-TileColor" content="#da532c">
		<meta name="theme-color" content="#ffffff">
		<link rel="stylesheet" href="css/studentfont.css">
		<link href="css/jquery/jquery-ui-1.10.3.custom.css" media="screen" rel="stylesheet" type="text/css" />
		<link href="css/student.css" media="screen" rel="stylesheet" type="text/css" />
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

	<body class="bg-40">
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
										<li><a href="../faculty/index.php"><?php echo constant("TI_HEADER_DROPDOWN_HEADER_FACULTY");?></a></li>
										<li><a href="../admin/index.php"><?php echo constant("TI_HEADER_DROPDOWN_HEADER_ADMIN");?></a></li>
									</ul>                            
								</li>
							</ul>
							<ul class="nav pull-right">
								<li class="dropdown">
								<a href="#" ><i class="icon-graduation-cap"></i>&nbsp;<?php echo constant('TI_SUB_HEADING1_REGISTRATION');?> </a>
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
											<li class="active"><a href="#add" data-toggle="tab"><i class="icon-graduation-cap"></i>&nbsp;<?php echo constant('TI_SUB_HEADING1_REGISTRATION');?></a></li>
										</ul>				
									</div>
									<div class="box-content padded">
										<div class="tab-content">  									
											<div class="tab-pane active" id="add" style="padding: 5px">
												<div class="box-content">
													
<?php if(isset($query_update)){

	echo constant('TI_STUDENT_REGISTRATION_ACCOUNT_ACTIVE_SUCCESSFULLY');
	
	
	?>						
<a href="<?php echo $query_general_setting['g_url'].'/student';?>"><?php echo $query_general_setting['g_url'].'/student';?></a>

<div class="form-actions">
<a href="<?php echo $query_general_setting['g_url'].'/student';?>" class="btn btn-gray"><?php echo  constant('TI_STUDENT_REGISTRATION_BUTTON_LOGIN');?></a>	
</div>

<?php } else{
	
	echo constant('TI_STUDENT_REGISTRATION_ACCOUNT_ALLREADY_ACTIVE');
	
	?>



<div class="form-actions">
<a href="<?php echo $query_general_setting['g_url'].'/student';?>" class="btn btn-gray"><?php echo  constant('TI_STUDENT_REGISTRATION_BUTTON_LOGIN');?></a>	
</div>

<?php }?>												                          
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