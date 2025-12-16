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
if(isset($_POST['submit']) && $_POST['admin_id']!="")
{	
	$admin_email = isset($_POST['admin_email'])? $_POST['admin_email']: 'false';	
	$admin_user_name = isset($_POST['admin_user_name'])? $_POST['admin_user_name']: false;	
	$admin_password = isset($_POST['admin_password'])? $_POST['admin_password']: false;	
	if($admin_password!="")
	{		
		$admin_password_md5=password_hash($admin_password, PASSWORD_DEFAULT);
	}




	$admin_area_permistion = isset($_POST['admin_area_permistion'])? $_POST['admin_area_permistion']: false;	
	$admin_name = isset($_POST['admin_name'])? $_POST['admin_name']: false;	
	
	if($admin_area_permistion!="")
	{
		$permistion="";
		@$area_permistion= $_POST['admin_area_permistion'];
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
		$admin_parmistion='2,3,4.1,4.2,5,6.1,6.2,7.1,7.2,8,9,10,11,12,13.1,13.2,13.3,14.1,15.1,15.2.1,15.2.2,15.2.3,15.2.4,15.2.5,15.2.6,15.2.7,15.2.8,15.3.1,15.3.2,15.4,15.5.1,15.5.2,15.6,16.1,16.2,16.3,16.4,16.5,16.6,16.7,16.8,16.9,17,18.1,18.2,19';// see all area in admin;
	}



	$query_select_user=mysqli_query($con,"SELECT * FROM admin WHERE admin_email='".$admin_email."'");
	

	if(mysqli_num_rows($query_select_user)>0)
	{

		$query_update_mysql_user=mysqli_query($con,"UPDATE admin SET admin_user_name='".$admin_user_name."', admin_password='".$admin_password."', admin_password_md5='".$admin_password_md5."', admin_area_permistion='".$admin_parmistion."' where admin_id='".decrypt_string($_POST['admin_id'])."'");
		if($query_update_mysql_user)
		{
			
			$message_success .= constant('TI_MESSAGE_USER_EDIT_SUCCESSFULLY');

		}
		else
		{
			$error .=  constant('TI_MESSAGE_USER_ERROR');
		}

	}
	else
	{
		$query_update_mysql_user=mysqli_query($con,"UPDATE admin SET admin_name='".$admin_name."', admin_email='".$admin_email."',admin_user_name='".$admin_user_name."',admin_password='".$admin_password."',admin_area_permistion='".$admin_parmistion."' where admin_id='".decrypt_string($_POST['admin_id'])."'");
		if($query_update_mysql_user)
		{
			
			$message_success .= constant('TI_MESSAGE_USER_EDIT_SUCCESSFULLY');

		}
		else
		{
			$error .=  constant('TI_MESSAGE_USER_ERROR');
		}

	}
	
}

if($_GET['aid']!="")
{
	$admin_id=decrypt_string($_GET['aid']);
	$query_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM admin where admin_id='".$admin_id."'"));
	
	$explode=explode(",",$query_result['admin_area_permistion']);		

	

}

?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-user"></i><?php echo constant('TI_MAIN_HEADING_USER');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_USER');?></a>
					</li>
				</ul>	
			</div>
			<div class="box-content padded">
				<div class="tab-content">        
					<?php include("message.php");?>
					<div class="tab-pane active" id="add" style="padding: 5px">
						<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">					
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_USER_USER_YOUR_NAME');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="admin_name" value="<?php echo $query_result['admin_name'];?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_USER_USER_EMAIL');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required,custom[email]]" name="admin_email" value="<?php echo $query_result['admin_email'];?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_USER_USER_NAME');?></label>
                                <div class="controls">
									<input type="text" name="admin_user_name"  class="validate[required,minSize[8]]" value="<?php echo $query_result['admin_user_name'];?>"/>
                                </div>
                            </div>
                        </div>
						
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_USER_USER_PASSWORD');?></label>
                                <div class="controls">
                                    <input type="password" name="admin_password" class="validate[required,minSize[8]]" value="<?php echo $query_result['admin_password'];?>"/>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_USER_PERMISTION');?></label>
                                <div class="controls">
                                    <select name="admin_area_permistion[]" class="chzn-select" multiple>
										<option><?php echo constant('TI_DROPDOWN_USER_PERMISSION');?></option> 
										<option value="2" <?php if(in_array("2",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_CATEGORY');?></option>
										<option value="3" <?php if(in_array("3",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_SUBJECT');?></option>
										<option value="4.1" <?php if(in_array("4.1",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_SUBJECT_QUESTION');?></option>
										<option value="4.2" <?php if(in_array("4.2",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_OBJECTIVE_QUESTION');?></option>
										<option value="5" <?php if(in_array("5",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_SUB_CATEGORY');?></option>
										<option value="6.1" <?php if(in_array("6.1",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_SUBJECT_EXAM');?></option>
										<option value="6.2" <?php if(in_array("6.2",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_OBJECTIVE_EXAM');?></option> 
										<option value="7.1" <?php if(in_array("7.1",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_SUBJECT_RESULT');?></option>
										<option value="7.2" <?php if(in_array("7.2",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_OBJECTIVE_RESULT');?></option> 
										<option value="8" <?php if(in_array("8",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_EXAM_PACKAGES');?></option> 
										<option value="9" <?php if(in_array("9",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_CENTER');?></option>
										<option value="10" <?php if(in_array("10",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_FACULTY');?></option>
										<option value="11" <?php if(in_array("11",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_STUDENT');?></option>				
										<option value="12" <?php if(in_array("12",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_NOTICE');?></option> 
										<option value="13.1" <?php if(in_array("13.1",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_WALLET_REFILL_STUDENT');?></option> 
										<option value="13.2" <?php if(in_array("13.2",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_WALLET_REFILL_CENTER');?></option>
										<option value="13.3" <?php if(in_array("13.3",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_WALLET_REFILL_HISTORY');?></option>
										<option value="14.1" <?php if(in_array("14.1",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_ADVERTISEMENT');?></option>
										<option value="15.1" <?php if(in_array("15.1",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_SETTING');?></option>
										<option value="15.2.1" <?php if(in_array("15.2.1",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_IMAGE_SLIDER');?></option>
										<option value="15.2.2" <?php if(in_array("15.2.2",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_KEYFEATURES');?></option>
										<option value="15.2.3" <?php if(in_array("15.2.3",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_HOMEABOUTUS');?></option>
										<option value="15.2.4" <?php if(in_array("15.2.4",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_COUNTER');?></option>
										<option value="15.2.5" <?php if(in_array("15.2.5",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_YOUTUB_VIDEO');?></option>
										<option value="15.2.6" <?php if(in_array("15.2.6",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_FAQ');?></option>
										<option value="15.2.7" <?php if(in_array("15.2.7",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_NEWSLETTER_SUBSCRIBERS');?></option>
										<option value="15.2.8" <?php if(in_array("15.2.8",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_EXAMCOVERED');?></option>
										<option value="15.3.1" <?php if(in_array("15.3.1",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_ABOUTUS');?></option>
										<option value="15.3.2" <?php if(in_array("15.3.2",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_STORY');?></option>
										<option value="15.4" <?php if(in_array("15.4",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_OUR_TEAM');?></option>
										<option value="15.5.1" <?php if(in_array("15.5.1",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_BLOG_CATEGORY');?></option>
										<option value="15.5.2" <?php if(in_array("15.5.2",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_BLOG');?></option>
										<option value="15.6" <?php if(in_array("15.6",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_WEBSITE_CONTACTUS');?></option>
										<option value="16.1" <?php if(in_array("16.1",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_GENERAL_SETTINGS');?></option>
										<option value="16.2" <?php if(in_array("16.2",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_SEO_SETTINGS');?></option>
										<option value="16.3" <?php if(in_array("16.3",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_MAIL_SETTINGS');?></option>
										<option value="16.4" <?php if(in_array("16.4",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_USER');?></option>
										<option value="16.5" <?php if(in_array("16.5",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_SOCIAL_ICON');?></option>
										<option value="16.6" <?php if(in_array("16.6",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_CURRENCY');?></option>
										<option value="16.7" <?php if(in_array("16.7",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_LANGUAGES');?></option>
										<option value="16.8" <?php if(in_array("16.8",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_PAYUMONEY');?></option>
										<option value="16.9" <?php if(in_array("16.9",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_PAYPAL');?></option>
										<option value="17" <?php if(in_array("17",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_EXPORT');?></option>
										<option value="18.1" <?php if(in_array("18.1",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_LOCALISATION_COUNTRY');?></option>
										<option value="18.2" <?php if(in_array("18.2",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_LOCALISATION_ZONE');?></option>

										<option value="19" <?php if(in_array("19",$explode)){echo 'selected="selected"';}?>><?php echo constant('TI_DESBOARD_ICON_FLIP_BOOK');?></option>

                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_USER_EDIT_USER');?></button>
							<input type="hidden" value="<?php echo constant('TI_BUTTON_USER_EDIT_USER');?>" name="submit">
							<input type="hidden" name="admin_id" value="<?php echo $_GET['aid'];?>">
							<a href="admin-user.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
							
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
</html>