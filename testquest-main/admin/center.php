<?php
include('include/configure.php');
if(!in_array("9", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success='';
$error='';

if (isset($_POST['submit'])) 
{ 
	$name = isset($_POST['name'])? $_POST['name']: false;
	$institution_name = isset($_POST['institution_name'])? $_POST['institution_name']: false;
	$adress = isset($_POST['adress'])? $_POST['adress']: false;	
	$about_center = isset($_POST['about_center'])? $_POST['about_center']: false;
	$country = isset($_POST['country'])? $_POST['country']: false;	
	$state = isset($_POST['state'])? $_POST['state']: false;
	$phoneno = isset($_POST['phoneno'])? $_POST['phoneno']: false;	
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
		$error .=constant('TI_MESSAGE_CENTER_ERROR_ALLREADY_EXIT');
	}
	else
	{	
		$query_center = "INSERT INTO center (name,institution_name, adress,about_center, country, state, phoneno, email_address, username, password, encrypt_password, registration_date, email_varification, status, account_number, center_language_default_name, center_language_default_code, center_language_default_id, center_language_default_directory, mail_activation, logo, avatar) VALUES('".$name."','{$institution_name}','{$adress}','{$about_center}', '{$country}', '{$state}','{$phoneno}', '{$email_address}', '{$username}', '{$password}', '{$encrypt_password}', now(), '{$email_varification}', '{$status}', '{$account_number}','','','0','',1,'','')";

		$result_center=mysqli_query($con,$query_center);	
		$lastinsert_id=mysqli_insert_id($con);
		if($result_center and !empty($lastinsert_id))
		{
			if(!empty($_FILES['logo']['name']))
			{		
				$img_dir="../images/center/logo/";	
				list($width, $height, $type, $attr) = getimagesize($_FILES["logo"]['tmp_name']);
				if($width<='200' && $height<='200')
				{
					$img = explode('.', $_FILES['logo']['name']);	

					$img_type=$img[1];//image type(like jpg.png,gif,bmp)
					$extension_type = strtolower($img_type);

					if(in_array($extension_type , array('jpg','jpeg', 'gif', 'png', 'bmp')))
					{
						if($extension_type=='jpg' || $extension_type=='jpeg' || $extension_type=='gif' || $extension_type=='png' || $extension_type=='bmp')
						{
							$random_digit=rand(0000,9999);
							$imageNewname=$random_digit.$_FILES['logo']['name'];
							$originalImage=$img_dir.$imageNewname;
							$fileupload=move_uploaded_file ($_FILES['logo']['tmp_name'],$originalImage);
							if($fileupload)
							{
								$query_update_center_logo=mysqli_query($con,"update center set logo='".$imageNewname."' where center_id='".$lastinsert_id."'");
							}
						}
					}
				}
			}
			if(!empty($_FILES['avatar']['name']))
			{		
				$img_dir="../images/center/avatar/";	
				list($width, $height, $type, $attr) = getimagesize($_FILES["avatar"]['tmp_name']);
				if($width<='200' && $height<='200')
				{
					$img = explode('.', $_FILES['avatar']['name']);	

					$img_type=$img[1];//image type(like jpg.png,gif,bmp)
					$extension_type = strtolower($img_type);

					if(in_array($extension_type , array('jpg','jpeg', 'gif', 'png', 'bmp')))
					{
						if($extension_type=='jpg' || $extension_type=='jpeg' || $extension_type=='gif' || $extension_type=='png' || $extension_type=='bmp')
						{
							$random_digit=rand(0000,9999);
							$imageNewname=$random_digit.$_FILES['avatar']['name'];
							$originalImage=$img_dir.$imageNewname;
							$fileupload=move_uploaded_file ($_FILES['avatar']['tmp_name'],$originalImage);
							if($fileupload)
							{
								$query_update_center_logo=mysqli_query($con,"update center set avatar='".$imageNewname."' where center_id='".$lastinsert_id."'");
							}
						}
					}
				}
			}




			$query_update_center=mysqli_query($con,"update center set center_language_default_name ='".$query_general_setting['g_language_default_name']."', center_language_default_code ='".$query_general_setting['g_language_default_code']."', center_language_default_id ='".$query_general_setting['g_language_default_id']."', center_language_default_directory ='".$query_general_setting['g_language_default_directory']."' where center_id='".$lastinsert_id."'");
			$message_success .= constant('TI_MESSAGE_CENTER_SUCCESSFULLY');
						
		}
		$g_smtp_host_name=$query_general_setting['g_smtp_host_name'];
		$g_smtp_user_name=$query_general_setting['g_smtp_user_name'];
		$g_smtp_password=$query_general_setting['g_smtp_password'];
		$g_smtp_port=$query_general_setting['g_smtp_port'];
		$g_smtp_secure=$query_general_setting['g_smtp_secure'];
		$g_smtp_from_mail=$query_general_setting['g_smtp_from_mail'];
		$g_enable_smtp_authentication=$query_general_setting['g_enable_smtp_authentication'];

		$to =$_POST['email_address'];
		$subject="Account details for center at "." ".$query_general_setting['g_organization'];
		require 'PHPMailerAutoload.php';
		$mail = new PHPMailer;
		//$mail->SMTPDebug = 3;                               // Enable verbose debug output

		$mail->isSMTP();                                      // Set mailer to use SMTP
		$mail->Host = $g_smtp_host_name;  // Specify main and backup SMTP servers
		$mail->SMTPAuth = $g_enable_smtp_authentication;                               // Enable SMTP authentication
		$mail->Username = $g_smtp_user_name;                 // SMTP username
		$mail->Password = $g_smtp_password;                           // SMTP password
		$mail->SMTPSecure = $g_smtp_secure;                           // Enable TLS encryption, `ssl` also accepted
		$mail->Port = $g_smtp_port;                                    // TCP port to connect to

		$mail->setFrom($g_smtp_from_mail, 'Mail form '.$query_general_setting['g_organization']);
		$mail->addAddress($to, $institution_name);     // Add a recipient
		//$mail->addAddress('ellen@example.com');               // Name is optional
		$mail->addReplyTo($query_general_setting['g_email'], 'Information');
		//$mail->addCC('cc@example.com');
		//$mail->addBCC('bcc@example.com');

		//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
		//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
		$mail->isHTML(true);                                  // Set email format to HTML

		$mail->Subject = $subject;

		$mail->Body='<b>Hello '.$institution_name.'</b>,<br><br>Thank you for registring at '.$query_general_setting['g_organization'].'. Your account is created. <br/><br/> you may login to '.$query_general_setting['g_url'].'/center/'.' using the following details<br><br> <b>Email:</b>'. htmlspecialchars($email_address, ENT_QUOTES).'<br><b> Password:</b> ' . htmlspecialchars($password, ENT_QUOTES).'<br/><br/><br/>Kind Regards,<br/>'.$query_general_setting['g_organization'];
		$mail->send();
		
	}
	

}


?>
<script type="text/javascript">

$(document).ready(function() {
	$('#Loading').hide();    
});

function check_username(){

	var username = $("#username_check").val();
	if(username.length > 2){
		$('#Loading').show();
		$.post("center-username-availablity.php", {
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
		
		var strURL="zone-find.php?country_id="+country_id;
		var req = getXMLHTTP();
		
		if (req) {
			
			req.onreadystatechange = function() {
				if (req.readyState == 4) {
					// only if "OK"
					if (req.status == 200) {						
						document.getElementById('zonediv').innerHTML=req.responseText;						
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
	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="icon-building"></i>
                        <?php echo constant('TI_MAIN_HEADING_CENTER');?> </h3>
                    </div>
                </div>
            </div>
        </div>       
		<div class="container-fluid padded">
			<div class="box">
				<?php include("message.php");?>
					<div class="box-header">    
						<ul class="nav nav-tabs nav-tabs-left">
							<li class="active">
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_CENTER');?></a>
							</li>
							<li>
								<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_CENTER');?></a>
							</li>
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>											
											<th><div><?php echo constant('TI_TABLE_HEADING_CENTER_NAME');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_CENTER_USER_NAME');?></div></th>							
											<th><div><?php echo constant('TI_TABLE_HEADING_CENTER_CODE');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_CENTER_EMAIL');?></div></th>	
											<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
										</tr>
									</thead>
									<tbody>
										<?php 
											$query_center_setting=mysqli_query($con,"select * from center order by center_id");
											$i=0;
											while($res=mysqli_fetch_array($query_center_setting))
											{ 
												$i++;										
											?>
											<tr>
												<td><?php echo ucfirst($res['institution_name']);?></td>
												<td><?php echo $res['username'];?></td>
												<td><?php echo $res['account_number'];?></td>		
												<td><?php echo $res['email_address'];?></td>		
												
												<td align="center">
													
													<?php
													if($res['status']==1)
													{?>														

													<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('center-status.php?cid=<?php echo encrypt_string($res['center_id']);?>')" class="btn btn-green btn-small" rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
													<?php }
													else
													{?>														

													<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('center-status.php?cid=<?php echo encrypt_string($res['center_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
													<?php }?>	




													<a data-toggle="modal" href="#question-modal-form" onclick="modal_view_center_profile('<?php echo constant('TI_POPUP_HEADING_CENTER_CENTER_PROFILE');?>',<?php echo $res['center_id'];?>)" class="btn btn-black btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_PROFILE');?>"><i class="fas fa-binoculars"></i></a>

													<a data-toggle="modal" href="center-edit.php?cid=<?php echo encrypt_string($res['center_id']);?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

													<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('center-delete.php?cid=<?php echo encrypt_string($res['center_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
												</td>
											</tr>
											<?php } ?>                                
										</tbody>
									</table>
								</div>
          
								<div class="tab-pane box" id="add" style="padding: 5px">
									<div class="box-content">
										<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" enctype="multipart/form-data">		
											<div class="padded">                   
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_NAME_2');?></label>
													<div class="controls">					
													   <input type="text" name="name" placeholder="<?php echo constant('TI_PLACEHOLDER_CENTERPROFILE_NAME_2');?>"/>
													</div>
												</div>
											</div>
											<div class="padded">       
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_CENTERPROFILE_NAME_OF_INSTITUTION');?></label>
													<div class="controls">						
													<input type="text" class="validate[required]" name="institution_name" placeholder="<?php echo constant('TI_PLACEHOLDER_CENTERPROFILE_NAME_OF_INSTITUTION');?>"/>						
													</div>
												</div>
											</div>
											<div class="padded">   
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_CENTERPROFILE_ADDRESS');?></label>
													<div class="controls">
														<div class="box closable-chat-box">
															<div class="box-content">
																<div class="chat-message-box">
																	<textarea name="adress" id="ttt" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_CENTERPROFILE_ADDRESS');?>" class="validate[required]"></textarea>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div class="padded"> 
											<div class="control-group">
												<label class="control-label"><?php echo constant('TI_LABEL_CENTER_ABOUT_US');?></label>
												<div class="controls">
													<div class="box closable-chat-box">
														<div class="box-content">
															<div class="chat-message-box">
																<textarea name="about_center" id="ttt" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_CENTER_ABOUT_US');?>" ></textarea>
															</div>
														</div>
													</div>
												</div>
											</div>
											</div>
											<div class="padded">                   
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_CENTERPROFILE_COUNTRY');?></label>
													<div class="controls">
														<?php 
														$query_country=mysqli_query($con,"select * from country where status=1");
														?>
														<select name="country" onChange="getState(this.value)"  class="validate[required]">
														<option value=""><?php echo constant('TI_LABEL_CENTERPROFILE_COUNTRY_OPTION');?></option>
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
													<label class="control-label"><?php echo constant('TI_LABEL_CENTERPROFILE_COUNTY_STATE');?></label>
													<div class="controls" id="zonediv">
														<select name="state"  class="validate[required]">
														<option value=""><?php echo constant('TI_LABEL_CENTERPROFILE_COUNTY_STATE_OPTION');?></option>
														</select>
													</div>
												</div>
											</div>
											<div class="padded">    
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_PHONE');?></label>
													<div class="controls">
														<input type="text" class="validate[required]" name="phoneno" placeholder="<?php echo constant('TI_PLACEHOLDER_CENTER_CENTER_PHONE');?>" />
													</div>
												</div>
											</div>
											<div class="padded">                   
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_EMAIL');?></label>
													<div class="controls">
														<input type="text" class="validate[required,custom[email]]" name="email_address" placeholder="<?php echo constant('TI_PLACEHOLDER_CENTERPROFILE_EMAIL_ADDRES');?>"/>
													</div>
												</div>
											</div>
											<div class="padded">  
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_LOGO_ADD');?></label>
													<div class="controls" >
														<input type="file" class="" name="logo" id="imgInp" /><br><b><?php echo constant('TI_INFORMATION_CENTER_AVATAR_LOGO');?></b>
													</div>
												</div>
											</div>
							


											<div class="padded">

												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_AVATAR');?></label>
													<div class="controls">
														<input type="file" class="" name="avatar" id="imgInp"/><br><b><?php echo constant('TI_INFORMATION_CENTER_AVATAR_LOGO');?></b>
													</div>
												</div>
											</div>
										
											<div class="padded">                   
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_CENTER_CENTER_PASSWORD');?></label>
													<div class="controls">
														<input type="password" name="password" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_CENTERPROFILE_PASWORD');?>"/>
													</div>
												</div>
											</div>		
														
														

											<div class="form-actions">
												<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_CENTER_ADD_CENTER');?></button>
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
	</body>



<!-----------HIDDEN QUESTION MODAL FORM - COMMON IN ALL PAGES ------>
<div id="question-modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel_question" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
    <div class="modal-body" id="modal-body-question"><?php echo constant('TI_LOADING_DATA');?></div>
    <div class="modal-footer">       
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
    </div>
</div>



<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i> <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_CENTER_DELETE');?></div>
    <div class="modal-footer">
    	<a href="" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>
<!-----------HIDDEN MODAL ACTIVE STATUS CONFIRMATION - COMMON IN ALL PAGES ------>

<div id="modal-status-active" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STATUS_DATA_ACTIVE');?></div>
    <div class="modal-footer">
    	<a href="#" id="active_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>


<div id="modal-status-deactive" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STATUS_DATA_DEACTIVE');?></div>
    <div class="modal-footer">    	
		<a href="#" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>

	
    </div>
</div>






<script>

function modal_status_active(param1)
{	
	document.getElementById('active_link').href = param1;
}

function modal_status_deactive(param1)
{	
	document.getElementById('deactive_link').href = param1;
}

function modal_delete(param1)
{
	document.getElementById('delete_link').href = param1;
}

function modal_view_center_profile(param1,param2)
{
	document.getElementById('modal-body-question').innerHTML = 
		'<iframe id="frame1" src="center-view.php?cid='+param2+'" width="100%" height="400" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel_question').innerHTML = param1.replace("_"," ");
}

</script>

</html>