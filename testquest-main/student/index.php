<?php 
include('include/configure.php');
if(isset($_SESSION['account_number']) and isset($_SESSION['student_id']))
{?>
<script>window.location = "home.php";</script>
<?php }


$message_success='';
$error='';

if(isset($_POST['login_type']))
{
	$email=isset($_POST['email'])? mysqli_real_escape_string($con,trim($_POST['email'])): false;
	$password=isset($_POST['password'])? mysqli_real_escape_string($con,trim($_POST['password'])): false;
	$UserStatus=1;
	$MailActivation=1;

	if((((!isset($email)) || (empty($email))) && (((!isset($password)) || (empty($password)))))){
		$error .=constant('TI_INDEX_MESSAGE_LOGIN_ERROR_EMAIL_PASSWORD_EMPTY_MESSAGE');
	} 
	elseif ((!isset($email)) || (empty($email))) {
		$error .= constant('TI_INDEX_MESSAGE_LOGIN_ERROR_EMAIL_EMPTY_MESSAGE');
	}
	elseif((!isset($password)) || (empty($password))) {
		$error .= constant('TI_INDEX_MESSAGE_LOGIN_ERROR_PASSWORD_EMPTY_MESSAGE');
	}
	else
	{
		
		
	//	if($stmt = $con->prepare('SELECT student_id, email_address, username, center_id, student_language_default_id, student_language_default_code, student_language_default_name, student_language_default_directory, account_number, encrypt_password FROM student WHERE email_address=? and status=? and mail_activation=?')) 
		
		if($stmt = $con->prepare('SELECT A.student_id, A.email_address, A.username, A.center_id, A.student_language_default_id, A.student_language_default_code, A.student_language_default_name, A.student_language_default_directory, A.account_number, A.encrypt_password FROM student A, center C WHERE A.email_address=? and A.status=? and A.mail_activation=? AND C.center_id=A.center_id AND C.status=1')) 
				
		{
			// Bind parameters (s = string, i = int, b = blob, etc), hash the password using the PHP password_hash function.
			$stmt->bind_param('sii', $email,$UserStatus,$MailActivation);
			$stmt->execute(); 
			$stmt->store_result();
			if ($stmt->num_rows ==1)
			{
				$stmt->bind_result($student_id, $email_address, $username, $center_id, $student_language_default_id, $student_language_default_code, $student_language_default_name, $student_language_default_directory, $account_number, $encrypt_password);
				$stmt->fetch();
				if(password_verify($password, $encrypt_password))
				{
					$token = getToken(25);
					$_SESSION['token_student'] = $token;
					$_SESSION['student_id'] = $student_id;
					$_SESSION['student_email_address'] = $email_address;
					$_SESSION['student_username'] = $username;
					$_SESSION['center_id'] = $center_id;

					$_SESSION['student_languages_id'] = $student_language_default_id;
					$_SESSION['student_languages_code'] = $student_language_default_code;
					$_SESSION['student_languages_name'] = $student_language_default_name;
					$_SESSION['student_languages_directory'] = $student_language_default_directory;
					$_SESSION['student_account_number'] = $account_number;

					$_SESSION['student_currency_default_name'] = $query_general_setting['g_currency_default_name'];
					$_SESSION['student_currency_default_code'] = $query_general_setting['g_currency_default_code'];
					$_SESSION['student_currency_default_id'] = $query_general_setting['g_currency_default_id'];
					$_SESSION['student_currency_symbol'] = $query_general_setting['g_currency_default_symbol'];

					// Update user token 
					$result_token = mysqli_query($con, "select count(*) as allcount from student_token where student_id='".$student_id."' and student_email='".$email_address."'");
					$row_token = mysqli_fetch_assoc($result_token);
					if($row_token['allcount'] > 0){
						mysqli_query($con,"update student_token set student_token='".$token."', timemodified=now() where student_id='".$student_id."' and student_email='".$email_address."'");
					}else{
						mysqli_query($con,"insert into student_token(student_id,student_email,student_token, timemodified) values('".$student_id."', '".$email_address."', '".$token."',now())");
					}
					$stmt->close();

					redirect_to('dashboard.php');
				}
				else
				{
					$error .= constant('TI_INDEX_MESSAGE_LOGIN_ERROR');
				}
			}
			else
			{		
				$error .= constant('TI_INDEX_MESSAGE_LOGIN_ERROR');					
			}
		}
		else
		{
			$error .= constant('TI_INDEX_MESSAGE_CONNECTION_ERROR');			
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
							$blank = isset( $_GET['blank'] )? '1': false;
							$mail = isset( $_GET['mail'] )? '1': false;
							$forget = isset( $_GET['forget'] )? '2': false;
							$forget1 = isset( $_GET['forget'] )? '1': false;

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
							<?php }
								
								$log=@$_GET['log'];

							 if(isset($error_message))
							 {
								 echo  $error_message ;
							 }
							 elseif($log==1)
							 {
								 $message = constant('TI_MESSAGE_INDEX_LOGOUT_SUCCESSFULY');//logout successfully message
							?>

								<script>
								$(document).ready(function() {
								function ask()
								{
								Growl.info({title:"<?php echo $message;?>",text:" "});
								}
								setTimeout(ask, 500);
								});
								</script>
							 <?php }
								
							else if($forget1==1)// forgot mail is successfully sent
							{
								 $message = constant('TI_MESSAGE_INDEX_MAIL_SENT_SUCCESSFULLY');
								?>

								<script>
								$(document).ready(function() {
								function ask()
								{
								Growl.info({title:"<?php echo $message;?>",text:" "});
								}
								setTimeout(ask, 500);
								});
								</script>
							 <?php
								
							}
							
							else if($forget==2)// forgot mail is failuery
							{
								 $message = constant('TI_MESSAGE_INDEX_MAIL_SENT_ERROR');
								?>

								<script>
								$(document).ready(function() {
								function ask()
								{
								Growl.info({title:"<?php echo $message;?>",text:" "});
								}
								setTimeout(ask, 500);
								});
								</script>
							 <?php
								
							}


							else if($mail==1)
							{
								 $message = constant('TI_MESSAGE_INDEX_MAIL_ERROR');// Id does not exist in our database
								?>

								<script>
								$(document).ready(function() {
								function ask()
								{
								Growl.info({title:"<?php echo $message;?>",text:" "});
								}
								setTimeout(ask, 500);
								});
								</script>
							 <?php
								
							}


							
							else if($blank==1)// Forgot email is blank
							{
								 $message = constant('TI_MESSAGE_INDEX_FORGOT_PASSWORD_ERROR');
								?>

								<script>
								$(document).ready(function() {
								function ask()
								{
								Growl.info({title:"<?php echo $message;?>",text:" "});
								}
								setTimeout(ask, 500);
								});
								</script>
							 <?php
								
							}
							
							 else
							 {
								 echo "<center>".constant('TI_INDEX_MESSAGE_INFORMATION')."</center>";//information message
							 }
							 ?>
							<aside id="sticky-social">
							<ul>
							<?php $query_social=mysqli_query($con,"select * from social_icon where social_status=1");
							  while($result_social=mysqli_fetch_array($query_social))
							  {
								  if($result_social['social_url']!='')
									{
							?>
								<li><a href="<?php echo $result_social['social_url']?>" class="<?php echo $result_social['social_class']?>" target="_blank"><span></a></li>
							<?php } }?>

							</ul>
							</aside>
                        <div class="login box" style="margin-top: 10px;">
                            <div class="box-header">
                                <span class="title"><?php echo constant('TI_MAIN_HEADING_INDEX_LOGIN');?></span>
                            </div>
                            <div class="box-content padded">                            
                                <form action="index.php" method="post" accept-charset="utf-8" class="separate-sections"><div style="display:none"><input type="hidden" name="login_type" value="admin" /></div>
									<center>
                                        <div style="height:100px; margin-top:10px">
                                            <div id="avatar" class="avatar ">                                <i class="fas fa-user-graduate icon-7x" style="color:#34495E;"></i> 
											
                                            </div>
                                        </div>                            
                                    </center>                                   
                                    <div class="input-prepend">
                                        <span class="add-on" href="#">
                                        <i class="icon-envelope"></i>
                                        </span>
                                        <input name="email" type="text" placeholder="<?php echo constant("TI_PLACEHOLDER_INDEX_EMAIL");?>" autocomplete="off" class="validate[required,custom[email]]">
                                    </div>
                                    <div class="input-prepend">
                                        <span class="add-on" href="#">
                                        <i class="icon-key"></i>
                                        </span>
                                        <input name="password" type="password" placeholder="<?php echo constant("TI_PLACEHOLDER_INDEX_PASSWORD");?>" autocomplete="off" class="validate[required]" id="password">

                                    </div>

									 <div class="input-prepend">
                                        <span class="add-on" >
                                       <input type="checkbox" id="showHide"> 
                                        </span>
										<input name="pass234word" type="text" placeholder="<?php echo constant("TI_INDEX_SHOW_PASSWORD");?>" autocomplete="off" readonly>									
                                    </div>



                                    <div class="row-fluid">
                                       <!--  <div class="span6">
                                            <a  data-toggle="modal" href="#modal-simple"  class="btn btn-blue btn-block" >
                                                <?php echo constant("TI_BUTTON_INDEX_FORGOT_PASSWORD");?>
                                            </a>
                                        </div> -->

										 <div class="span6">
                                            <a  href="forgot-password.php"  class="btn btn-blue btn-block" >
                                                <?php echo constant("TI_BUTTON_INDEX_FORGOT_PASSWORD");?>
                                            </a>
                                        </div>





                                        <div class="span6">
                                            <input type="submit" class="btn btn-gray btn-block "  value="<?php echo constant('TI_BUTTON_INDEX_LOGIN');?>"/>
                                        </div>
                                    </div>
									<div class="row-fluid">
									<?php if($query_general_setting['front_student_register_status']==1){?>
                                        <div class="span12">
											<a href="registration.php"  class="btn btn-gold btn-block" ><?php echo constant('TI_BUTTON_INDEX_STUDENT_REGISTRATION');?></a>   
										</div>
                                    <?php } ?>   
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- <hr /> -->
                       <?php include("copyright.php");?>
                    </div>
                </div>
            </div>
        </div>    
        <div id="modal-simple" class="modal hide fade" style="top:30%;">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            <h6 id="modal-tablesLabel"><?php echo constant('TI_MAIN_HEADING_INDEX_RESET_PASSWORD_LOGIN');?></h6>
          </div>
          <div class="modal-body" style="padding:20px;">          
			<form action="forgetpassword_mail.php" method="post" accept-charset="utf-8">             
				<div class="input-prepend">
				<span class="add-on" href="#">
				<i class="icon-envelope"></i>
				</span>
				<input name="email" type="text" placeholder="<?php echo constant("TI_PLACEHOLDER_INDEX_EMAIL");?>" autocomplete="off" class="validate[required,custom[email]]">
				</div>
				<input type="submit" value="<?php echo constant('TI_BUTTON_INDEX_SEND_MAIL');?>"  class="btn btn-blue btn-medium"/>
            </form>  
		</div>
          <div class="modal-footer">
            <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
          </div>
        </div>  
	</body>
</html>