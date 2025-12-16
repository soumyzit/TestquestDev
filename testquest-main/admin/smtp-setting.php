<?php
include('include/configure.php');
if(!in_array("16.3", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success='';
$error='';

if(isset($_POST['submit']))
{	
	$g_smtp_host_name = isset($_POST['g_smtp_host_name'])? $_POST['g_smtp_host_name']: false;
	$g_smtp_user_name = isset($_POST['g_smtp_user_name'])? $_POST['g_smtp_user_name']: false;
	$g_smtp_password = isset($_POST['g_smtp_password'])? $_POST['g_smtp_password']: false;
	$g_smtp_port = isset($_POST['g_smtp_port'])? $_POST['g_smtp_port']: false;
	$g_smtp_secure = isset($_POST['g_smtp_secure'])? $_POST['g_smtp_secure']: false;	
	$g_smtp_from_mail = isset($_POST['g_smtp_from_mail'])? $_POST['g_smtp_from_mail']: false;
	$g_enable_smtp_authentication = isset($_POST['g_enable_smtp_authentication'])? $_POST['g_enable_smtp_authentication']: false;

	$query_update_smtp_setting=mysqli_query($con,"update general_setting set g_smtp_host_name='".$g_smtp_host_name."',g_smtp_user_name='".$g_smtp_user_name."',	g_smtp_password='".$g_smtp_password."',g_smtp_port='".$g_smtp_port."',g_smtp_secure='".$g_smtp_secure."',g_smtp_from_mail='".$g_smtp_from_mail."',g_enable_smtp_authentication='".$g_enable_smtp_authentication."' where g_id=1");	
	
	if($query_update_smtp_setting)
	{
		$message_success .= constant('TI_MESSAGE_MAIL_SETTING_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_MAIL_SETTING_ERROR');
	}	
}
$query_smtp_setting=mysqli_fetch_array(mysqli_query($con,"select g_smtp_host_name,g_smtp_user_name,g_smtp_password,g_smtp_port,g_enable_smtp_authentication, g_smtp_secure, g_smtp_from_mail from general_setting where g_id=1"));
	
?>
<script type="text/javascript">
	$(document).ready(function () {
		$("#showHide").click(function () {
			if ($(".password").attr("type")=="password") {
				$(".password").attr("type", "text");
			}
			else{
				$(".password").attr("type", "password");
			}
	
		});
	});
</script>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-envelope"></i><?php echo constant('TI_MAIN_HEADING_MAIL_SETTING');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING1_MAIL_SETTING');?></a>
					</li>
				</ul>	
			</div>
	<div class="box-content padded">
		<div class="tab-content">        
			<?php include("message.php");?>
			<div class="tab-pane active" id="add" style="padding: 5px">
				<form method="post" action="" class="form-horizontal validatable" enctype="multipart/form-data">
                        <div class="padded">
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_MAIL_SETTING_HOST_NAME');?> </label>
                                <div class="controls">
                                    <input type="text" name="g_smtp_host_name" value="<?php echo $query_smtp_setting['g_smtp_host_name']; ?>"/>
                                </div>
                            </div>							
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_MAIL_SETTING_SMTP_USER_NAME');?> </label>
                                <div class="controls">                                  

									<input type="text" name="g_smtp_user_name" value="<?php echo $query_smtp_setting['g_smtp_user_name']; ?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_MAIL_SETTING_SMTP_PASSWORD');?> </label>
                                <div class="controls">                             
								<input type="password" class="password" name="g_smtp_password" value="<?php echo $query_smtp_setting['g_smtp_password']; ?>">&nbsp;&nbsp;<input type="checkbox" id="showHide"> <?php echo constant('TI_INFORMATION_SMTP_SETTING_SMTP_SHOW_PASSWORD');?>

                                </div>
                            </div>			
							 
							 <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_MAIL_SETTING_TCP_PORT');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="g_smtp_port" value="<?php echo $query_smtp_setting['g_smtp_port']; ?>"/>
									
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_MAIL_SETTING_SMTP_ENABLE_SMTP_AUTHENTICATION');?> </label>
                                <div class="controls">
                                    <select name="g_enable_smtp_authentication"  class="chzn-select">
									<option value="true" <?php if($query_smtp_setting['g_enable_smtp_authentication']=='true'){echo 'selected="selected"';}?>><?php echo constant('TI_LABEL_MAIL_SETTING_SMTP_ENABLE_AUTHENTICATION_TRUE');?></option>
									<option value="false" <?php if($query_smtp_setting['g_enable_smtp_authentication']=='false'){echo 'selected="selected"';}?>><?php echo constant('TI_LABEL_MAIL_SETTING_SMTP_ENABLE_AUTHENTICATION_FALSE');?></option> 
									</select>
									
                                </div>
                            </div> 
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_MAIL_SETTING_SMTP_SECURE');?> </label>
                                <div class="controls">
                                    <input type="text"  name="g_smtp_secure" value="<?php echo $query_smtp_setting['g_smtp_secure']; ?>"/><br><b><?php echo constant('TI_INFORMATION_SMTP_SETTING_SMTP_SECURE');?></b>
									
                                </div>
                            </div> 		
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_MAIL_SETTING_SMTP_FROM_MAIL');?> </label>
                                <div class="controls">
                                    <input type="text" name="g_smtp_from_mail" value="<?php echo $query_smtp_setting['g_smtp_from_mail']; ?>"/>
                                </div>
                            </div>
						</div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_SMTP_SETTING_UPDATE');?> </button>
							<input type="hidden" value="Update_setting" name="submit">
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