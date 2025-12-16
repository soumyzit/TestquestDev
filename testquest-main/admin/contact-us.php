<?php
include('include/configure.php');
if(!in_array("15.6", $explode_permistion))//100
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
	$con_address = isset($_POST['con_address'])? $_POST['con_address']: false;	
	$con_phone = isset($_POST['con_phone'])? $_POST['con_phone']: false;
	$con_fex = isset($_POST['con_fex'])? $_POST['con_fex']: false;
	$con_email = isset($_POST['con_email'])? $_POST['con_email']: false;
	$con_status = isset($_POST['con_status'])? $_POST['con_status']: 0;	
	$latitude = isset($_POST['latitude'])? $_POST['latitude']: false;
	$longitude = isset($_POST['longitude'])? $_POST['longitude']: false;
	$api_key = isset($_POST['api_key'])? $_POST['api_key']: false;	

	$query_update_contact=mysqli_query($con,"update contact_us set con_address='".$con_address."', con_phone='".$con_phone."', con_fex='".$con_fex."', con_email='".$con_email."',	con_status='".$con_status."', latitude='".$latitude."', longitude='".$longitude."', api_key='".$api_key."' where con_id=1");

	if($query_update_contact)
	{
		$message_success .= constant('TI_MESSAGE_CONTACT_US_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_CONTACT_US_ERROR');
	}
	
}
$query_con=mysqli_fetch_array(mysqli_query($con,"select * from contact_us where con_id=1"));	
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="fas fa-id-card-alt"></i><?php echo constant('TI_MAIN_HEADING_WEB_CONTACT_US');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING1_WEB_CONTACT_US');?></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_WEB_CONTACT_US_ADDRESS');?> </label>
                                <div class="controls">
									<div class="box closable-chat-box">
                                        <div class="box-content">
											<div class="chat-message-box">
											<textarea name="con_address" id="con_address" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_CONTACT_US_ADDRESS');?>"><?php echo $query_con['con_address'];?></textarea>
											</div>
                                        </div>
                                    </div>                                   
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEB_CONTACT_US_PHONE');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="con_phone" value="<?php echo $query_con['con_phone'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_CONTACT_US_PHONE');?>"/>
                                </div>
                            </div>	

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEB_CONTACT_US_FAX_NUMBER');?> </label>
                                <div class="controls">
                                    <input type="text" class="" name="con_fex" value="<?php echo $query_con['con_fex'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_CONTACT_US_FAX_NUMBER');?>"/>

									
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEB_CONTACT_US_EMAIL');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="con_email" value="<?php echo $query_con['con_email'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_CONTACT_US_EMAIL');?>"/>
                                </div>
                            </div>	

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEB_CONTACT_US_MAP_STATUS');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="con_status" <?php if( $query_con['con_status']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEB_CONTACT_US_MAPAPIKEY');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="api_key" value="<?php echo $query_con['api_key'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_CONTACT_US_MAPAPIKEY');?>"/>
                                </div>
                            </div> 
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEB_CONTACT_US_LATITUDE');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="latitude" value="<?php echo $query_con['latitude'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_CONTACT_US_LATITUDE');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEB_CONTACT_US_LONGITUDE');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="longitude" value="<?php echo $query_con['longitude'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_CONTACT_US_LONGITUDE');?>"/>
                                </div>
                            </div>			

                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_CONTACT_US_UPDATE');?> </button>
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