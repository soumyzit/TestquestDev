<?php
include('include/configure.php');
if(!in_array("10", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';


if (isset($_POST['submit'])) 
{ 	
	if(isset($_POST['faculty_subject_name'])!="")
	{
		$faculty_subject_name="";
		@$faculty_subject= $_POST['faculty_subject_name'];
		if( is_array($faculty_subject))
		{
			foreach($faculty_subject as $key => $val)
			{
				$faculty_subject_name .= "$val,";
			}
		}
		$faculty_subject_parmistion= substr($faculty_subject_name,0,-1);
	}
	else
	{
		$faculty_subject_parmistion=0;
	}	

	$faculty_name = isset($_POST['faculty_name'])? $_POST['faculty_name']: false;
	$faculty_phone = isset($_POST['faculty_phone'])? $_POST['faculty_phone']: false;
	$fatulty_address = isset($_POST['fatulty_address'])? $_POST['fatulty_address']: false;
	$faculty_email = isset($_POST['faculty_email'])? $_POST['faculty_email']: false;
	$faculty_password = isset($_POST['faculty_password'])? $_POST['faculty_password']: false;
	if(isset($faculty_password))
	{
		$faculty_password_md5=password_hash($_POST['faculty_password'], PASSWORD_DEFAULT);
	}
	$faculty_status =1;	

	$query_select_faculty=mysqli_query($con,"SELECT * FROM faculty where faculty_email ='".$faculty_email."'");
	if(mysqli_num_rows($query_select_faculty)>0)
	{
		$error .= constant('TI_MESSAGE_FACULTY_ERROR_ALLREADY_EXITS');
	}
	else
	{
		$query_insert_faculty = "INSERT INTO faculty (faculty_name, faculty_phone, fatulty_address, faculty_email, faculty_password, faculty_password_md5, faculty_subject_name, faculty_status, faculty_language_default_name, faculty_language_default_code, faculty_language_default_id, faculty_language_default_directory) VALUES('".$faculty_name."','".$faculty_phone."','".$fatulty_address."','".$faculty_email."','".$faculty_password."','".$faculty_password_md5."','".$faculty_subject_parmistion."','".$faculty_status."','','','0','')";
		$result_faculty=mysqli_query($con,$query_insert_faculty);
		$lastinsert_id=mysqli_insert_id($con);

		if($result_faculty)
		{
			$query_update_language=mysqli_query($con,"update faculty set faculty_language_default_name ='".$query_general_setting['g_language_default_name']."', faculty_language_default_code ='".$query_general_setting['g_language_default_code']."', faculty_language_default_id ='".$query_general_setting['g_language_default_id']."', faculty_language_default_directory ='".$query_general_setting['g_language_default_directory']."' where faculty_id='".$lastinsert_id."'");
		}



		require 'PHPMailerAutoload.php';
		$g_smtp_host_name=$query_general_setting['g_smtp_host_name'];
		$g_smtp_user_name=$query_general_setting['g_smtp_user_name'];
		$g_smtp_password=$query_general_setting['g_smtp_password'];
		$g_smtp_port=$query_general_setting['g_smtp_port'];
		$g_smtp_secure=$query_general_setting['g_smtp_secure'];
		$g_smtp_from_mail=$query_general_setting['g_smtp_from_mail'];	
		$g_enable_smtp_authentication=$query_general_setting['g_enable_smtp_authentication'];

		$to =$faculty_email;
		$subject="Account details for faculty at "." ".$query_general_setting['g_organization'];
		$mail = new PHPMailer;
		//$mail->SMTPDebug = 3;                               // Enable verbose debug output

		$mail->isSMTP();                                      // Set mailer to use SMTP
		$mail->Host = $g_smtp_host_name;  // Specify main and backup SMTP servers
		$mail->SMTPAuth = $g_enable_smtp_authentication;      // Enable SMTP authentication
		$mail->Username = $g_smtp_user_name;                 // SMTP username
		$mail->Password = $g_smtp_password;                           // SMTP password
		$mail->SMTPSecure = $g_smtp_secure;                           // Enable TLS encryption, `ssl` also accepted
		$mail->Port = $g_smtp_port;                                    // TCP port to connect to

		$mail->setFrom($g_smtp_from_mail, $query_general_setting['g_organization']);
		$mail->addAddress($to, $faculty_name);     // Add a recipient
		//$mail->addAddress('ellen@example.com');               // Name is optional
		$mail->addReplyTo($g_smtp_from_mail, 'Information');
		//$mail->addCC('cc@example.com');
		//$mail->addBCC('bcc@example.com');

		//$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
		//$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
		$mail->isHTML(true);                                  // Set email format to HTML

		$mail->Subject = $subject;
		$mail->Body='<b>Hello '.$faculty_name.'</b>,<br><br> Admin at '.$query_general_setting['g_organization'].' has registered you as a faculty. You may login to '.$query_general_setting['g_url'].'/faculty/index.php/'.' using the following details<br><br> <b>Email:</b>'. htmlspecialchars($faculty_email, ENT_QUOTES).'<br><b> Password:</b> ' . htmlspecialchars($faculty_password, ENT_QUOTES).'<br/><br/><br/>Kind Regards,<br/>'.$query_general_setting['g_organization'];	
	
		$mail->send();
		if($result_faculty)
		{
			$message_success .= constant('TI_MESSAGE_FACULTY_ADD_SUCCESS');
		}
		else
		{
			$error .=  constant('TI_MESSAGE_FACULTY_ADD_ERROR');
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
                        <i class="fas fa-chalkboard-teacher"></i>
                        <?php echo constant('TI_MAIN_HEADING_FACULTY');?> </h3>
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
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_FACULTY');?></a>
							</li>
							<li>
							
								<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_FACULTY');?></a>
							
							</li>
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>
											
											<th><div><?php echo constant('TI_TABLE_HEADING_FACULTY_NAME');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_FACULTY_EMAIL');?></div></th> 
											<th><div><?php echo constant('TI_TABLE_HEADING_FACULTY_SUBJECT_NAME');?></div></th> 											
											<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
										</tr>
									</thead>
									<tbody>
										<?php 
											$query=mysqli_query($con,"select * from faculty order by faculty_id");
											$i=0;
												while($row=mysqli_fetch_array($query))
												{ 
													$subject_id_explode=explode(",",$row['faculty_subject_name']);
													$count=count($subject_id_explode);
													$subject_name="";
													for($i=0;$i<$count;$i++)
													{
													

														$query_subject_name=mysqli_fetch_array(mysqli_query($con,"SELECT subjects.subjects_id, subjects.subjects_status,subjects_description.subject_name,subjects_description.languages_id FROM subjects INNER join subjects_description ON subjects.subjects_id = subjects_description.subjects_id where languages_id='".$_SESSION['admin_languages_id']."' and subjects.subjects_id='".$subject_id_explode[$i]."'"));

														$subject_name .=$query_subject_name['subject_name'].', ';

													}									
											?>
											<tr>
												<td><?php echo $row['faculty_name'];?></td>
												<td><?php echo $row['faculty_email'];?></td>
												<td><?php echo substr($subject_name, 0 , -2);?></td>
												
												<td align="center">
													<?php
													if($row['faculty_status']==1)
													{?>
													<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('faculty-status.php?fid=<?php echo encrypt_string($row['faculty_id']);?>')" class="btn btn-green btn-small" rel="tooltip" 				data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
													<?php }
													else
													{?>										

													<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('faculty-status.php?fid=<?php echo encrypt_string($row['faculty_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
													<?php }?>
													<a data-toggle="modal" href="faculty-edit.php?fid=<?php echo encrypt_string($row['faculty_id']); ?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

													<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('faculty-delete.php?fid=<?php echo encrypt_string($row['faculty_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
													
												</td>
											</tr>
											<?php } ?>                                
										</tbody>
									</table>
								</div>
         
			<div class="tab-pane box" id="add" style="padding: 5px">
                <div class="box-content">
                	<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">	
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_FACULTY_LABEL_FACULTY_NAME');?></label>
                                <div class="controls">
                                   <input type="text" name="faculty_name" value="" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_FACULTY_FACULTY_NAME');?>"/>
                                </div>
                            </div>
                        </div>
						
						
						<div class="padded">  
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_FACULTY_LABEL_ADDRESS');?></label>
                                <div class="controls">
                                    <div class="box closable-chat-box">
                                        <div class="box-content">
                                                <div class="chat-message-box">
                                                <textarea name="fatulty_address" id="ttt" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_FACULTY_ADDRESS');?>"></textarea>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
						 </div>
						 <div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_FACULTY_LABEL_PHONE');?></label>
                                <div class="controls">
                                   <input type="text" name="faculty_phone" value="" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_FACULTY_PHONE');?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_FACULTY_LABEL_FACULTY_EMAIL');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required,custom[email]]" name="faculty_email" placeholder="<?php echo constant('TI_PLACEHOLDER_FACULTY_FACULTY_EMAIL');?>"/>
                                </div>
                            </div>
                        </div>
						
						
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_FACULTY_LABEL_PASSWORD');?></label>
                                <div class="controls">
                                    <input type="password" value=""  name="faculty_password" class="validate[required,minSize[8]]" placeholder="<?php echo constant('TI_PLACEHOLDER_FACULTY_PASSWORD');?>"/>

									
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_FACULTY_LABEL_SUBJECT_NAME');?></label>
                                <div class="controls">
                                    <select name="faculty_subject_name[]" class="chzn-select" multiple >
										<?php
											$query=mysqli_query($con,"SELECT subjects.subjects_id, subjects.subjects_status,subjects_description.subject_name,subjects_description.languages_id FROM subjects INNER join subjects_description ON subjects.subjects_id = subjects_description.subjects_id where languages_id='".$_SESSION['admin_languages_id']."'");

										while($row=mysqli_fetch_array($query))
										{ 
										?>
										                             	
										<option value="<?php echo $row['subjects_id'];?>"><?php echo $row['subject_name'];?></option>
										<?php } ?>     
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_FACULTY_FACULTY_ADD');?></button>
							<input type="hidden" value="Add new faculty" name="submit">
                        </div>
                    </form>                
                </div>                
			</div>
			<!----CREATION FORM ENDS--->
            
		</div>
	</div>
</div>            
</div>       
<?php include("copyright.php");?>
</div>
</div>




</body>


<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_FACULTY_DELETE');?></div>
    <div class="modal-footer">
    	<a href="#" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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

function modal_delete(param1)
{
	document.getElementById('delete_link').href = param1;
}

function modal_status_active(param1)
{
	document.getElementById('active_link').href = param1;
}

function modal_status_deactive(param1)
{
	document.getElementById('deactive_link').href = param1;
}

</script>

</html>