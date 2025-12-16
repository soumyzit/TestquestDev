<?php
include('include/configure.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
//print_R($_SESSION);
$message_success='';
$error='';
?>
<script language="javascript" type="text/javascript">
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
	function getadmin(admin_id){
		
		var strURL="admin_find.php?admin_id="+admin_id;
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('admindiv').innerHTML=req.responseText;						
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

<script> 
	function togglecheckboxes(master,group)
	{ 
		var cbarray = document.getElementsByName(group); 
		for(var i = 0; i < cbarray.length; i++)
		{
			cbarray[i].checked = master.checked; 
		}
	} 
</script>


<?php
if (isset($_POST['submit'])) 
{ 
	
	$subject = isset($_POST['subject_name'])? $_POST['subject_name']: false;
	$message = isset($_POST['message'])? $_POST['message']: false;

	$query_student_result=mysqli_fetch_array(mysqli_query($con,"select * from student where student_id='".$_SESSION['student_id']."'"));

	$query_center_result=mysqli_fetch_array(mysqli_query($con,"select * from center where center_id='".$_SESSION['center_id']."'"));

	$query_category_result=mysqli_fetch_array(mysqli_query($con,"select * from catigories_description where categories_id='".$query_student_result['category_id']."' and languages_id='".$_SESSION['student_languages_id']."'"));



	$message_html="";
	require 'PHPMailerAutoload.php';
	$g_smtp_host_name=$query_general_setting['g_smtp_host_name'];
	$g_smtp_user_name=$query_general_setting['g_smtp_user_name'];
	$g_smtp_password=$query_general_setting['g_smtp_password'];
	$g_smtp_port=$query_general_setting['g_smtp_port'];
	$g_smtp_secure=$query_general_setting['g_smtp_secure'];
	$g_smtp_from_mail=$query_general_setting['g_smtp_from_mail'];	
	$g_enable_smtp_authentication=$query_general_setting['g_enable_smtp_authentication'];

	$to =$query_center_result['email_address'];
	$subject=$subject;
	$mail = new PHPMailer;
	//$mail->SMTPDebug = 3;                               // Enable verbose debug output

	$mail->isSMTP();                                      // Set mailer to use SMTP
	$mail->Host = $g_smtp_host_name;  // Specify main and backup SMTP servers
	$mail->SMTPAuth = $g_enable_smtp_authentication;                               // Enable SMTP authentication
	$mail->Username = $g_smtp_user_name;                 // SMTP username
	$mail->Password = $g_smtp_password;                           // SMTP password
	$mail->SMTPSecure = $g_smtp_secure;                           // Enable TLS encryption, `ssl` also accepted
	$mail->Port = $g_smtp_port;                                    // TCP port to connect to

	$mail->setFrom($g_smtp_from_mail, $query_student_result['first_name'].' ('.$query_center_result['institution_name'].')');
	$mail->addAddress($to, $query_general_setting['g_organization']);     // Add a recipient
	//$mail->addAddress('ellen@example.com');               // Name is optional
	$mail->addReplyTo($_SESSION['student_email_address'], $query_student_result['first_name']);
	//$mail->addCC('cc@example.com');
	//$mail->addBCC('bcc@example.com');

	//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
	//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
	$mail->isHTML(true);      // Set email format to HTML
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
	$html.='<table width="100%" bgcolor="#f6f8f1" border="0" cellpadding="0" cellspacing="0">';
	$html.='<tr>';
	  $html.='<td>';      
		$html.='<table bgcolor="#e7e7e7" class="content" align="center" cellpadding="0" cellspacing="0" border="0">';
		 $html.='<tr>';
		$html.='<td bgcolor="#c7d8a7" style="padding: 20px 20px 20px 0;" align="center"><img src="'.$query_general_setting['g_url'].'/images/logo/'.$query_general_setting['g_logo'].'"></td>';	 
		$html.='</tr>';	  
		 $html.='<tr>';
			$html.='<td bgcolor="#c7d8a7" class="header">';       
			   $html.='<table class="col425" align="left" border="0" cellpadding="0" cellspacing="0" style="width: 100%;">';  
				$html.=' <tr>';
				  $html.=' <td height="40">';
					
				   $html.='</td>';
				 $html.='</tr>';
			   $html.='</table>';       
			 $html.='</td>';
		   $html.='</tr>';
			
		   $html.='<tr>';
			 $html.='<td class="innerpadding borderbottom">';
			   $html.='<table width="100%" border="0" cellspacing="0" cellpadding="0">';          
					$html.=' <tr>';
						$html.='<td class="bodycopy-1">Hello '.$query_center_result['name'].',</td>';   
					$html.='</tr>';					
					$html.=' <tr>';
						$html.='<td style="padding: 20px 0 20px 20px;"> ';
							$html.='<table class="buttonwrapper" border="0" cellspacing="0" cellpadding="0">';
								$html.='<tr>';
									$html.='<td class="bodycopy-1">'.$subject.'</td>';
								$html.='</tr>';
								$html.='<tr>';
									$html.='<td class="bodycopy-1">'.$message.'</td>';
								$html.='</tr>';
							$html.=' </table>';
						$html.='</td>';
					$html.='</tr>';   
					
					$html.=' <tr>';
						$html.='<td class="bodycopy-1" style="height:60px"></td>';   
					$html.='</tr>';

					$html.=' <tr>';
						$html.='<td class="bodycopy-1">Thanks,<br/>'.$query_student_result['first_name'].'</td>';   
					$html.='</tr>';

			   $html.='</table>';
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

	$mail->Body=$html;
	
	if($mail->send())
	{
		$message_success .= constant('TI_STUDENT_MAIL_MESSAGE');
	}
	else
	{
		$error .= constant('TI_STUDENT_MAIL_MESSAGE_ERROR');
	}
}

if (isset($_POST['submit2'])) 
{
	
	if($_POST['to']=="admin")
	{
		$subject = isset($_POST['subject_name'])? $_POST['subject_name']: false;
		$message = isset($_POST['message'])? $_POST['message']: false;

		$query_student_result=mysqli_fetch_array(mysqli_query($con,"select * from student where student_id='".$_SESSION['student_id']."'"));

		$query_center_result=mysqli_fetch_array(mysqli_query($con,"select * from center where center_id='".$_SESSION['center_id']."'"));

		$query_category_result=mysqli_fetch_array(mysqli_query($con,"select * from catigories_description where categories_id='".$query_student_result['category_id']."' and languages_id='".$_SESSION['student_languages_id']."'"));

		$message_html="";
		require 'PHPMailerAutoload.php';
		$g_smtp_host_name=$query_general_setting['g_smtp_host_name'];
		$g_smtp_user_name=$query_general_setting['g_smtp_user_name'];
		$g_smtp_password=$query_general_setting['g_smtp_password'];
		$g_smtp_port=$query_general_setting['g_smtp_port'];
		$g_smtp_secure=$query_general_setting['g_smtp_secure'];
		$g_smtp_from_mail=$query_general_setting['g_smtp_from_mail'];
		$g_enable_smtp_authentication=$query_general_setting['g_enable_smtp_authentication'];
		
		if($_POST['cbg2']!="")
		{
			$checkBox1 = implode(',', $_POST['cbg2']);
			$checkBox= explode(',',$checkBox1);
			for ($i=0; $i<sizeof($checkBox); $i++)
			{
				$query_admin=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM admin where admin_id='".$checkBox[$i]."'"));
				

			$to =$query_admin['admin_email'];
		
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
			$mail->addAddress($to, $query_general_setting['g_organization']);     // Add a recipient
			//$mail->addAddress('ellen@example.com');               // Name is optional
			$mail->addReplyTo($_SESSION['student_email_address'], $_SESSION['student_username']);
			$mail->addCC($query_center_result['email_address']);
			//$mail->addBCC('bcc@example.com');

			//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
			//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
			$mail->isHTML(true);    // Set email format to HTML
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
	$html.='<table width="100%" bgcolor="#f6f8f1" border="0" cellpadding="0" cellspacing="0">';
	$html.='<tr>';
	  $html.='<td>';      
		$html.='<table bgcolor="#e7e7e7" class="content" align="center" cellpadding="0" cellspacing="0" border="0">';
		 $html.='<tr>';
		$html.='<td bgcolor="#c7d8a7" style="padding: 20px 20px 20px 0;" align="center"><img src="'.$query_general_setting['g_url'].'/images/logo/'.$query_general_setting['g_logo'].'"></td>';	 
		$html.='</tr>';	  
		 $html.='<tr>';
			$html.='<td bgcolor="#c7d8a7" class="header">';       
			   $html.='<table class="col425" align="left" border="0" cellpadding="0" cellspacing="0" style="width: 100%;">';  
				$html.=' <tr>';
				  $html.=' <td height="40">';
					
				   $html.='</td>';
				 $html.='</tr>';
			   $html.='</table>';       
			 $html.='</td>';
		   $html.='</tr>';
			
		   $html.='<tr>';
			 $html.='<td class="innerpadding borderbottom">';
			   $html.='<table width="100%" border="0" cellspacing="0" cellpadding="0">';          
					$html.=' <tr>';
						$html.='<td class="bodycopy-1">Hello '.$query_center_result['name'].',</td>';   
					$html.='</tr>';					
					$html.=' <tr>';
						$html.='<td style="padding: 20px 0 20px 20px;"> ';
							$html.='<table class="buttonwrapper" border="0" cellspacing="0" cellpadding="0">';
								$html.='<tr>';
									$html.='<td class="bodycopy-1">'.$subject.'</td>';
								$html.='</tr>';
								$html.='<tr>';
									$html.='<td class="bodycopy-1">'.$message.'</td>';
								$html.='</tr>';
							$html.=' </table>';
						$html.='</td>';
					$html.='</tr>';   
					
					$html.=' <tr>';
						$html.='<td class="bodycopy-1" style="height:60px"></td>';   
					$html.='</tr>';

					$html.=' <tr>';
						$html.='<td class="bodycopy-1">Thanks,<br/>'.$query_student_result['first_name'].'</td>';   
					$html.='</tr>';

			   $html.='</table>';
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
	$mail->Body=$html;
	if($mail->send())

			{
			$message_success .= constant('TI_STUDENT_MAIL_MESSAGE');
			}
			else
			{
			$error .= constant('TI_STUDENT_MAIL_MESSAGE_ERROR');
			}			
		}
	}
	else
	{
		$error .= constant('TI_CONTACT_ERROR_INFO');
	}
  }
}

$query_center_result=mysqli_fetch_array(mysqli_query($con,"select * from center where center_id='".$_SESSION['center_id']."'"));

$query_country_result=mysqli_fetch_array(mysqli_query($con,"select * from country where country_id='".$query_center_result['country']."'"));

$query_zone_result=mysqli_fetch_array(mysqli_query($con,"select * from zone where country_id='".$query_center_result['country']."' and zone_id='".$query_center_result['state']."'"));
?>

<body>
        <div class="main-content">
          <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="icon-envelope"></i>
                       <?php echo constant('TI_MAIN_HEADING_CONTACT');?></h3>
                    </div>

                </div>
            </div>
        </div>
        
	<div class="container-fluid padded">
	<div class="box">
	<?php include("message.php");?>
                       
	<div class="box-header">
    
		<ul class="nav nav-tabs nav-tabs-left">
			<li class="active">	<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> <?php echo constant('TI_SUB_HEADING1_CONTACT');?></a></li>
			<li><a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_CONTACT');?> </a></li>
		</ul>
        
	</div>
	<div class="box-content padded">
		<div class="tab-content">						
            <div class="tab-pane  active" id="list" style="padding: 5px">
               <div class="box-content"> 
			   

<div class="row-fluid">
	<div class="span6">
		<div class="box">
			<div class="box-header">
				<span class="title"><i class="icon-reorder"></i>&nbsp;<?php echo constant('TI_STUDENT_SUB_HEADING1_MAIL');?></span>
			</div>
			<div class="box-content scrollable">
				<div class="box-section news with-icons">

				<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" >

						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CONTACT_SUBJECT');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="subject_name" placeholder="<?php echo constant('TI_PLACEHOLDER_CONTACT_SUBJECT');?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CONTACT_MESSAGE');?></label>
                                <div class="controls">
                                   
									<div class="box closable-chat-box">									
									<div class="chat-message-box">
									<textarea name="message" class="validate[required]" id="text_for_signature" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_CONTACT_MESSAGE');?>"></textarea>
									</div>
									</div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray" id="buttonClass"><?php echo constant('TI_BUTTON_CONTACT_SEND_MAIL');?></button>
							<input type="hidden" name="submit" value="submit">
                        </div>
                    </form> 
				</div>
			</div>
		</div>
	</div>

	<div class="span6">
		<div class="box">
			<div class="box-header">
				<span class="title"><i class="icon-reorder"></i>&nbsp;<?php echo constant('TI_STUDENT_SUB_HEADING2_MAIL');?></span>
			</div>
			<div class="box-content scrollable">
				<div class="box-section news with-icons">
					<div class='package'>
					<table cellpadding='0' cellspacing='0' border='0'>
					<tr><td><?php echo constant('TI_STUDENT_MAIL_INFO_CENTER_NAME');?></td><td><?php echo $query_center_result['institution_name']?></td></tr>
					<tr><td><?php echo constant('TI_STUDENT_MAIL_INFO_ADDRESS');?></td><td><?php echo $query_center_result['adress']?></td></tr>
					<tr><td><?php echo constant('TI_STUDENT_MAIL_INFO_STATE_ZONE');?></td><td><?php echo $query_zone_result['name']?></td></tr>
					<tr><td><?php echo constant('TI_STUDENT_MAIL_INFO_COUNTRY');?></td><td><?php echo $query_country_result['name']?></td></tr>
					<tr><td><?php echo constant('TI_STUDENT_MAIL_INFO_PHONE_NO');?></td><td><?php echo $query_center_result['phoneno']?></td></tr>
					<tr><td><?php echo constant('TI_STUDENT_MAIL_INFO_EMAIL');?></td><td><?php echo $query_center_result['email_address']?></td></tr>
					<tr><td></td><td></td></tr>
					
					</table>
					</div>				
				</div>
			</div>
		</div>
	</div>
</div>





				  
                </div>
			</div>
			<div class="tab-pane box" id="add" style="padding: 5px">
               <div class="box-content">

<div class="row-fluid">
	<div class="span6">
		<div class="box">
			<div class="box-header">
				<span class="title"><i class="icon-reorder"></i>&nbsp;<?php echo constant('TI_STUDENT_SUB_HEADING1_MAIL');?></span>
			</div>
			<div class="box-content scrollable">
				<div class="box-section news with-icons">
					<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" id="chk_option" onsubmit="return confirm_update();">

						<div class="padded">       
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CONTACT_ADMIN');?></label>
                                <div class="controls">
									<select name="to" class="validate[required]" onChange="getadmin(this.value)">
									<option value=""><?php echo constant('TI_DROPDOWN_CONTACT_ADMIN_NAME');?></option>  
									<option value="admin"><?php echo constant('TI_LABEL_CONTACT_ADMIN');?></option>
									</select>
                                </div>
                            </div>
						</div>

						<div class="padded">
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CONTACT_SUBJECT');?></label>
                                <div class="controls">                                   
									<input type="text" class="validate[required]" name="subject_name" placeholder="<?php echo constant('TI_PLACEHOLDER_CONTACT_SUBJECT');?>"/>
                                </div>
                            </div>
                        </div>

						
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_CONTACT_MESSAGE');?></label>
                                <div class="controls">
                                   
									<div class="box closable-chat-box">									
									<div class="chat-message-box">									
									<textarea name="message" class="validate[required]" id="text_for_signature" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_CONTACT_MESSAGE');?>"></textarea>
									</div>
									</div>
                                </div>
                            </div>
                        </div>
						
						
                     <div id="admindiv"></div> 

                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray" id="buttonClass"><?php echo constant('TI_BUTTON_CONTACT_SEND_MAIL');?></button>
							<input type="hidden" name="submit2" value="submit">
                        </div>

                    </form>
				 </div>
			</div>
		 </div>
	 </div>
	 <div class="span6">
		<div class="box">
			<div class="box-header">
				<span class="title"><i class="icon-reorder"></i>&nbsp;<?php echo constant('TI_STUDENT_SUB_HEADING2_MAIL');?></span>
			</div>
			<div class="box-content scrollable">
				<div class="box-section news with-icons">
					<div class='package'>
					<table cellpadding='0' cellspacing='0' border='0'>
					<tr><td><?php echo constant('TI_NAME');?></td><td><?php echo $query_general_setting['g_organization']?></td></tr>
					<tr><td><?php echo constant('TI_STUDENT_MAIL_INFO_ADDRESS');?></td><td><?php echo $query_general_setting['g_address']?></td></tr>
					
					<tr><td><?php echo constant('TI_STUDENT_MAIL_INFO_PHONE_NO');?></td><td><?php echo $query_general_setting['g_phone']?></td></tr>
					<tr><td><?php echo constant('TI_STUDENT_MAIL_INFO_EMAIL');?></td><td><?php echo $query_general_setting['g_email']?></td></tr>
					<tr><td></td><td></td></tr>
					
					</table>
					</div>		
				 </div>
			</div>
		 </div>
	 </div>
 </div>










				
                       
                </div>                
          </div>
            
		</div>
	</div>
</div>
</div>       
  <?php include("copyright.php");?>  
		</div>
	</div>

<script type="text/javascript">
    function confirm_update() {
        check=false;
        var aCheckbox = document.getElementById('chk_option').elements;
        for(i=0;i<aCheckbox.length;++i)
        {
            if(aCheckbox[i].type=='checkbox' && aCheckbox[i].checked)
           {
               check=true;
           }
         }
         if(check==true)
         {
             return true;
        }
        else
		{
			alert("<?php echo constant('TI_ALERT_MESSAGE_CONTACT_ADMIN')?>");
			return false;
		}

    }
    </script>
</body>