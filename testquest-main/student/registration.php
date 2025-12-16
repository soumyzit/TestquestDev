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

if (isset($_POST['submit'])) 
{ 
	$category_id = isset($_POST['category_id'])? $_POST['category_id']: false;	
	//$subcategories_id = isset($_POST['subcategories_id'])? $_POST['subcategories_id']: false;	
	$first_name = isset($_POST['first_name'])? $_POST['first_name']: false;	
	$second_name = isset($_POST['second_name'])? $_POST['second_name']: false;	
	$surname_name = isset($_POST['surname_name'])? $_POST['surname_name']: false;	
	$birth_date = isset($_POST['birth_date'])? $_POST['birth_date']: false;
	$center_id = isset($_POST['center_id'])? $_POST['center_id']: false;	
	$country = isset($_POST['country'])? $_POST['country']: false;	
	$state = isset($_POST['state'])? $_POST['state']: false;	
	$email_address = isset($_POST['email_address'])? $_POST['email_address']: false;	
	$username = isset($_POST['username'])? strtolower($_POST['username']): false;	
	$password = isset($_POST['password'])? $_POST['password']: false;
	$encrypt_password = isset($_POST['password'])? password_hash($_POST['password'], PASSWORD_DEFAULT): false;
	$registration_date  = 'now()';
	$email_varification=0;
	$status=1;
	$account_number=accountNumber();
	
	$subcategories_ids = [];

	$query_subcat = mysqli_query($con, "SELECT `subcategories_id` FROM `subcategories` WHERE categories_id = $category_id");

	while ($row = mysqli_fetch_assoc($query_subcat)) {
		$subcategories_ids[] = $row['subcategories_id'];
	}
	$subcategories_id = implode(',', $subcategories_ids);

	if($birth_date!="")
	{
		$dobexplode=explode("/",$birth_date);
		$dob_day=$dobexplode[1];
		$dob_month=$dobexplode[0];
		$dob_year=$dobexplode[2];
		$birthdat_date_create=$dob_year.'-'.$dob_month.'-'.$dob_day;
	}

	$query_select_student=mysqli_query($con,"SELECT * FROM student where email_address='".$email_address."'");

	$package_query = mysqli_query($con, "SELECT `packages_id` FROM packages where category_id='" . $category_id . "'"); //print_r($package_id);die;
	
	if(mysqli_num_rows($query_select_student)>0)
	{
		$error .=constant('TI_REGISTRATION_ERROR_ALLREADY_EXIT');
	}
	//else
	elseif ($category_id != '') 
	{	
		if (mysqli_num_rows($package_query) > 0) {

		while ($row = mysqli_fetch_assoc($package_query)) {
			$package_id = $row['packages_id'];
			}
		//echo $subcategories_id;exit;

			$query_student = "INSERT INTO student (category_id, subcategories_id, first_name,second_name, surname_name, birth_date, mobile_no, address, center_id, country, state, email_address, username, password, encrypt_password, registration_date, status, account_number, student_language_default_name, student_language_default_code, student_language_default_id, student_language_default_directory,mail_activation,avatar) VALUES('{$category_id}', '{$subcategories_id}', '{$first_name}', '{$second_name}','{$surname_name}', '{$birthdat_date_create}', '','','{$center_id}', '{$country}','{$state}', '{$email_address}','{$username}', '{$password}','{$encrypt_password}',now(),'{$status}', '{$account_number}','','','0','','1','')";
//echo $query_student;exit;
			$result_student=mysqli_query($con,$query_student);	
			$lastinsert_id=mysqli_insert_id($con);
			if($result_student)
			{	
				if($query_general_setting["student_reg_wallet_promo_status"]==1)
				{				
					$query_student_wallet=mysqli_query($con,"insert into wallet (w_account_number, w_amount_in,w_amount_out, w_net_balance, w_date, w_mode, w_remark) values('".$account_number."','".$query_general_setting["student_reg_wallet_promo_amount"]."','0.00','".$query_general_setting["student_reg_wallet_promo_amount"]."',now(),'1','Welcome Promo Amount')");//for student wallet
				}

					
				$email=$_POST['email_address'];
				$stmt = $con->prepare('SELECT student_id,first_name, email_address, username,    account_number, encrypt_password FROM `student` WHERE email_address=?');
				$stmt->bind_param('s', $email);
				$stmt->execute(); 
				$stmt->store_result();
				if ($stmt->num_rows ==1)
				{
					$stmt->bind_result($student_id,$first_name, $email_address, $username, $account_number, $encrypt_password);
					$stmt->fetch();
					if(password_verify($password, $encrypt_password))
					{
						$_SESSION['student_id'] = $student_id;
						$_SESSION['student_email_address'] = $email_address;
						$_SESSION['student_username'] = $username;				
						$_SESSION['student_account_number'] = $account_number;

						$_SESSION['student_languages_id'] = $query_general_setting['g_language_default_id'];
						$_SESSION['student_languages_code'] = $query_general_setting['g_language_default_code'];
						$_SESSION['student_languages_name'] = $query_general_setting['g_language_default_name'];
						$_SESSION['student_languages_directory'] = $query_general_setting['g_language_default_directory'];			

						$_SESSION['student_currency_default_name'] = $query_general_setting['g_currency_default_name'];
						$_SESSION['student_currency_default_code'] = $query_general_setting['g_currency_default_code'];
						$_SESSION['student_currency_default_id'] = $query_general_setting['g_currency_default_id'];
						$_SESSION['student_currency_symbol'] = $query_general_setting['g_currency_default_symbol'];

						$query_update_language=mysqli_query($con,"update student set student_language_default_name ='".$query_general_setting['g_language_default_name']."', student_language_default_code ='".$query_general_setting['g_language_default_code']."', student_language_default_id ='".$query_general_setting['g_language_default_id']."', student_language_default_directory ='".$query_general_setting['g_language_default_directory']."' where student_id='".$lastinsert_id."'");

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
						$subject="Account details for student at "." ".$query_general_setting['g_organization'];
						$mail = new PHPMailer;
						//$mail->SMTPDebug = 3;                               // Enable verbose debug output

						$mail->isSMTP();                                      // Set mailer to use SMTP
						$mail->Host = $g_smtp_host_name;  // Specify main and backup SMTP servers
						$mail->SMTPAuth = $g_enable_smtp_authentication;                               // Enable SMTP authentication
						$mail->Username = $g_smtp_user_name;                 // SMTP username
						$mail->Password = $g_smtp_password;                           // SMTP password
						$mail->SMTPSecure = $g_smtp_secure;                           // Enable TLS encryption, `ssl` also accepted
						$mail->Port = $g_smtp_port;                                    // TCP port to connect to

						$mail->setFrom($g_smtp_from_mail,'Thank you for registring and activated your account '.$query_general_setting['g_organization']);
						$mail->addAddress($to, $query_general_setting['g_organization']);     // Add a recipient
						//$mail->addAddress('ellen@example.com');               // Name is optional				
						$mail->addReplyTo($g_smtp_from_mail, 'Do Not Reply');
						//$mail->addCC('cc@example.com');
						//$mail->addBCC('bcc@example.com');

						//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
						//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
						$mail->isHTML(true);                                  // Set email format to HTML

						$mail->Subject = $subject;
						$mail->Body='<b>Hello '.$first_name.'</b>,<br><br>Thank you for registring at '.$query_general_setting['g_organization'].'. Your account is created and must be activated before can use it.<br/> To activate the account click on the following link or copy-paste it in your browser.<br/><br/><a href="'.$query_general_setting['g_url'].'/student/mailconfirm.php?task=registration.active&token='.$lastinsert_id.'">'.$query_general_setting['g_url'].'/student/mailconfirm.php?task=registration.active&token='.$lastinsert_id.'</a> <br/><br/>After activation you may login to '.$query_general_setting['g_url'].'/student/'.' using the following<br><br> <b>Email:</b>'. htmlspecialchars($email_address, ENT_QUOTES).'<br><b> Password:</b> ' . htmlspecialchars($password, ENT_QUOTES).'<br/><br/><br/>Kind Regards,<br/>'.$query_general_setting['g_organization'];	
					
						if($mail->send())
						{
							redirect_to('registration-message.php?token='.$lastinsert_id); 			
						} 
						else
						{
							$error .= constant('TI_STUDENT_REGISTRATION_MAIL_MYSQL_ERROR');
							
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
	else {
				echo "In this category no Packages available.";
				exit;
			}

}


?>
<?php if($query_general_setting['front_student_register_status']==1){?>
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
	function getSubcategory(category_id) {		
		
		var strURL="subcategory_find.php?category_id="+category_id;
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('subcategorydiv').innerHTML=req.responseText;						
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
	</head>

	<body class="bg-40">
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
			<?php include("message_s.php");?>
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
													
													<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">



													<div class="padded">       
														<div class="control-group">
															<label class="control-label"><?php echo constant('TI_LABEL_EXAM_CATEGORY_NAME');?><font color="red"> *</font></label>
															<div class="controls">
																<select name="category_id" onChange="getSubcategory(this.value)">
																<option><?php echo constant('TI_DROPDOWN_EXAM_CATEGORY_NAME');?></option>  
																	<?php
																	$query=mysqli_query($con,"SELECT catigories.categories_id, catigories.categories_status,catigories_description.categories_name,catigories_description.languages_id FROM catigories INNER join catigories_description ON catigories.categories_id = catigories_description.categories_id where languages_id='".$query_general_setting['g_language_default_id']."' and categories_status=1");


																	while($result_category=mysqli_fetch_array($query))
																	{
																	?>
																	<option value="<?php echo $result_category['categories_id'];?>"><?php echo $result_category['categories_name'];?></option>
																	
																	<?php }?>
																</select>
															</div>
														</div>
													</div>
													
													<!-- <div class="padded">                   
														<div class="control-group">
															<label class="control-label"><?php echo constant('TI_LABEL_EXAM_SUB_CATEGORY_NAME');?></label>
															 <div class="controls" id="subcategorydiv">
																<select name="subcategory_id" class="chzn-select">	
																	<option><?php echo constant('TI_DROPDOWN_EXAM_SELECT_CATEGORY_FIRST');?></option>			
																</select>
															</div>
														</div>
													</div> -->
													<input type="hidden" name="subcategory_id"/>
													
													<div class="padded">       
														<div class="control-group">
															<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_FIRST_NAME');?><font color="red"> *</font></label>
															<div class="controls">						
															<input type="text" class="validate[required]" name="first_name"/>						
															</div>
														</div>
													</div>



													<div class="padded">       
														<div class="control-group">
															<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_SECOND_NAME');?></label>
															<div class="controls">						
															<input type="text" class="" name="second_name"/>						
															</div>
														</div>
													</div>

													<div class="padded">       
														<div class="control-group">
															<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_SURNAME');?><font color="red"> *</font></label>
															<div class="controls">						
															<input type="text" class="validate[required]" name="surname_name"/>						
															</div>
														</div>
													</div>
													<div class="padded">                   
														<div class="control-group">
															<label class="control-label"><?php echo constant('TI_LABEL_STUDENT_PROFILE_STUDENT_DATEOFBIRTH');?><font color="red"> *</font></font></label>
															<div class="controls">
															 
																<input type="text" name="birth_date"  class="validate[required,custom[dateFormat]] datepicker"/>
															</div>
														</div>
													</div>
													<div class="padded">       
														<div class="control-group">
															<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_NAME_OF_INSTITUTION');?></label>
															<div class="controls">
																<select name="center_id" class="validate[required]">
																<option value=""><?php echo constant('TI_DROPDOWN_REGISTRATION_CENTER_NAME');?></option> 
																<?php $query_center=mysqli_query($con,"select * from center where status=1");
																	  while($center_result=mysqli_fetch_array($query_center))
																	  {
																		$query_country=mysqli_fetch_array(mysqli_query($con,"select * from country where country_id='".$center_result['country']."'"));

																		$query_zone=mysqli_fetch_array(mysqli_query($con,"select * from zone where zone_id='".$center_result['state']."' and country_id='".$center_result['country']."'"));

																		  ?>
																			<option value="<?php echo $center_result['center_id'];?>"><?php echo $center_result['institution_name'].'('.$query_zone['name'].', '.$query_country['name'].')';?></option>
																				
																	<?php }?>
																</select>
															</div>
														</div>
													</div>											
                                                        <!--
														<div class="padded">                   
															<div class="control-group">
																<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_COUNTRY');?></label>
																<div class="controls">
																
																
																	<?php 
																	$query_country=mysqli_query($con,"select * from country where status=1");
																	?>
																	<select name="country" onChange="getState(this.value)">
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
																	<select name="state">
																	<option><?php echo constant("TI_REGISTRATION_LABEL_COUNTRY_OPTION");?></option>
																	</select>
																</div>
															</div>
														</div>-->
														<input type="hidden" name="state"/>
														<input type="hidden" name="country" value="99"/>

														<div class="padded">                   
															<div class="control-group">
																<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_EMAIL_ADDRES');?><font color="red"> *</font></label>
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
																<label class="control-label"><?php echo constant('TI_REGISTRATION_LABEL_PASSWORD');?><font color="red"> *</font></label>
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