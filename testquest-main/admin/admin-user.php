<?php
include('include/configure.php');
if(!in_array("16.4", $explode_permistion))//100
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
	if(isset($_POST['area_permistion']))
	{
		$permistion="";
		@$area_permistion= $_POST['area_permistion'];
		if( is_array($area_permistion))
		{			
			foreach($area_permistion as $key => $val)
			{
				$permistion .= "$val,";
			}
		}
		$admin_parmistion= substr($permistion,0,-1);
	}
	else
	{
		$admin_parmistion='2,3,4.1,4.2,5,6.1,6.2,7.1,7.2,8,9,10,11,12,13.1,13.2,13.3,14.1,15.1,15.2.1,15.2.2,15.2.3,15.2.4,15.2.5,15.2.6,15.2.7,15.2.8,15.3.1,15.3.2,15.4,15.5.1,15.5.2,15.6,16.1,16.2,16.3,16.4,16.5,16.6,16.7,16.8,16.9,17,18.1,18.2, 19';// see all area in admin
	}

	$admin_name = isset($_POST['admin_name'])? $_POST['admin_name']: false;
	$admin_email = isset($_POST['admin_email'])? $_POST['admin_email']: false;
	$admin_user_name = isset($_POST['admin_user_name'])? $_POST['admin_user_name']: false;
	$admin_password = isset($_POST['admin_password'])? $_POST['admin_password']: false;	
	
	if($admin_password!="")
	{		
		$admin_password_md5=password_hash($admin_password, PASSWORD_DEFAULT);
	}

	$query_select_user=mysqli_query($con,"SELECT * FROM admin where admin_email='".$admin_email."'");
	if(mysqli_num_rows($query_select_user)>0)
	{
		$error .= constant('TI_USER_ERROR_EMAIL_EXITS');
	}
	else
	{
		$query_insert_user = "INSERT INTO admin (admin_name,admin_email, admin_user_name, admin_password, admin_password_md5, admin_area_permistion) VALUES('{$admin_name}','{$admin_email}','{$admin_user_name}','{$admin_password}','{$admin_password_md5}','{$admin_parmistion}')";

		$result_user=mysqli_query($con,$query_insert_user);
		if($result_user)
		{
			$message_success .= constant('TI_MESSAGE_USER_SUCCESSFULLY');
		}
		else
		{
			$error .=  constant('TI_MESSAGE_USER_ERROR');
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
                        <i class="icon-user"></i>
                        <?php echo constant('TI_MAIN_HEADING_USER');?> </h3>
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
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_USER');?></a>
							</li>
							<li>
								<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_USER');?></a>
							</li>
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>
											<th><div><?php echo constant('TI_TABLE_HEADING_USER_ID');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_USER_USER_NAME');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_USER_USER_EMAIL');?></div></th> <th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
										</tr>
									</thead>
									<tbody>
										<?php 
											$query=mysqli_query($con,"select * from admin order by admin_id");
											while($row=mysqli_fetch_array($query))
											{
											?>
											<tr>
												<td><?php echo $row['admin_name'];?></td>		<td><?php echo $row['admin_user_name'];?></td>
												<td><?php echo $row['admin_email'];?></td>
												
												<td align="center">
<?php
if($row['admin_status']==1)
{?>
<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('admin-user-status.php?aid=<?php echo encrypt_string($row['admin_id']);?>')" class="btn btn-green btn-small"rel="tooltip" 				data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
<?php }
else
{?>	
<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('admin-user-status.php?aid=<?php echo encrypt_string($row['admin_id']);?>')" class="btn btn-gold btn-small"rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
<?php }?>

<a data-toggle="modal" href="admin-user-edit.php?aid=<?php echo encrypt_string($row['admin_id']);?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('admin-user-delete.php?aid=<?php echo encrypt_string($row['admin_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_USER_USER_YOUR_NAME');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="admin_name" placeholder="<?php echo constant('TI_PLACEHOLDER_USER_NAME');?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_USER_USER_EMAIL');?></label>
                                <div class="controls">
									<input type="text" class="validate[required,custom[email]]" name="admin_email" placeholder="<?php echo constant('TI_PLACEHOLDER_USER_USER_EMAIL');?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_USER_USER_NAME');?></label>
                                <div class="controls">
                                   <input type="text" name="admin_user_name" value="" class="validate[required,minSize[8]]" placeholder="<?php echo constant('TI_PLACEHOLDER_USER_USER_NAME');?>"/>
                                </div>
                            </div>
                        </div>
						
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_USER_USER_PASSWORD');?></label>
                                <div class="controls">
                                    <input type="password" value=""  name="admin_password" class="validate[required,minSize[8]]" placeholder="<?php echo constant('TI_PLACEHOLDER_USER_USER_PASSWORD');?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_USER_PERMISTION');?></label>
                                <div class="controls">
                                    <select name="area_permistion[]" class="chzn-select" multiple>
										<option><?php echo constant('TI_DROPDOWN_USER_PERMISSION');?></option>                             	
											<option value="2"><?php echo constant('TI_DESBOARD_ICON_CATEGORY');?></option>
											<option value="3"><?php echo constant('TI_DESBOARD_ICON_SUBJECT');?></option>
											<option value="4.1"><?php echo constant('TI_DESBOARD_ICON_SUBJECT_QUESTION');?></option>
											<option value="4.2"><?php echo constant('TI_DESBOARD_ICON_OBJECTIVE_QUESTION');?></option>
											<option value="5"><?php echo constant('TI_DESBOARD_ICON_SUB_CATEGORY');?></option>
											<option value="6.1"><?php echo constant('TI_DESBOARD_ICON_SUBJECT_EXAM');?></option>
											<option value="6.2"><?php echo constant('TI_DESBOARD_ICON_OBJECTIVE_EXAM');?></option> 
											<option value="7.1"><?php echo constant('TI_DESBOARD_ICON_SUBJECT_RESULT');?></option>
											<option value="7.2"><?php echo constant('TI_DESBOARD_ICON_OBJECTIVE_RESULT');?></option> 
											<option value="8"><?php echo constant('TI_DESBOARD_ICON_EXAM_PACKAGES');?></option> 
											<option value="9"><?php echo constant('TI_DESBOARD_ICON_CENTER');?></option>
											<option value="10"><?php echo constant('TI_DESBOARD_ICON_FACULTY');?></option>
											<option value="11"><?php echo constant('TI_DESBOARD_ICON_STUDENT');?></option>				
											<option value="12"><?php echo constant('TI_DESBOARD_ICON_NOTICE');?></option> 
											<option value="13.1"><?php echo constant('TI_DESBOARD_WALLET_REFILL_STUDENT');?></option> 
											<option value="13.2"><?php echo constant('TI_DESBOARD_WALLET_REFILL_CENTER');?></option>
											<option value="13.3"><?php echo constant('TI_DESBOARD_WALLET_REFILL_HISTORY');?></option>
											<option value="14.1"><?php echo constant('TI_DESBOARD_ICON_ADVERTISEMENT');?></option>
											<option value="15.1"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_SETTING');?></option>
											<option value="15.2.1"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_IMAGE_SLIDER');?></option>
											<option value="15.2.2"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_KEYFEATURES');?></option>
											<option value="15.2.3"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_HOMEABOUTUS');?></option>
											<option value="15.2.4"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_COUNTER');?></option>
											<option value="15.2.5"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_YOUTUB_VIDEO');?></option>
											<option value="15.2.6"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_FAQ');?></option>
											<option value="15.2.7"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_NEWSLETTER_SUBSCRIBERS');?></option>
											<option value="15.2.8"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_EXAMCOVERED');?></option>
											<option value="15.3.1"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_ABOUTUS');?></option>
											<option value="15.3.2"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_STORY');?></option>
											<option value="15.4"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_OUR_TEAM');?></option>
											<option value="15.5.1"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_BLOG_CATEGORY');?></option>
											<option value="15.5.2"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_BLOG');?></option>
											<option value="15.6"><?php echo constant('TI_DESBOARD_ICON_WEBSITE_CONTACTUS');?></option>
											<option value="16.1"><?php echo constant('TI_DESBOARD_ICON_GENERAL_SETTINGS');?></option>
											<option value="16.2"><?php echo constant('TI_DESBOARD_ICON_SEO_SETTINGS');?></option>
											<option value="16.3"><?php echo constant('TI_DESBOARD_ICON_MAIL_SETTINGS');?></option>
											<option value="16.4"><?php echo constant('TI_DESBOARD_ICON_USER');?></option>
											<option value="16.5"><?php echo constant('TI_DESBOARD_ICON_SOCIAL_ICON');?></option>
											<option value="16.6"><?php echo constant('TI_DESBOARD_ICON_CURRENCY');?></option>
											<option value="16.7"><?php echo constant('TI_DESBOARD_ICON_LANGUAGES');?></option>
											<option value="16.8"><?php echo constant('TI_DESBOARD_ICON_PAYUMONEY');?></option>
											<option value="16.9"><?php echo constant('TI_DESBOARD_ICON_PAYPAL');?></option>
											<option value="17"><?php echo constant('TI_DESBOARD_ICON_EXPORT');?></option>

											<option value="18.1"><?php echo constant('TI_DESBOARD_ICON_LOCALISATION_COUNTRY');?></option>
											<option value="18.2"><?php echo constant('TI_DESBOARD_ICON_LOCALISATION_ZONE');?></option>

											<option value="19"><?php echo constant('TI_DESBOARD_ICON_FLIP_BOOK');?></option>


                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_USER_ADD_USER');?></button>
							<input type="hidden" value="Add new User" name="submit">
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
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_USER_DELETE');?></div>
    <div class="modal-footer">
    	<a href="user_delete.php?u_id=<?php echo $row['u_id'];?>" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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
    	<a href="user_status.php?u_id=<?php echo $row['u_id'];?>" id="active_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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
    	<a href="user_status.php?u_id=<?php echo $row['u_id'];?>" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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