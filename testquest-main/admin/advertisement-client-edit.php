<?php
include('include/configure.php');
if(!in_array("14.1", $explode_permistion))//100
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
if(isset($_POST['submit']) && $_POST['ac_id']!="")
{	
	$ac_name = isset($_POST['ac_name'])? $_POST['ac_name']: false;	
	$ac_address = isset($_POST['ac_address'])? $_POST['ac_address']: false;	
	$ac_phone = isset($_POST['ac_phone'])? $_POST['ac_phone']: false;
	$ac_email = isset($_POST['ac_email'])? $_POST['ac_email']: false;	
	$ac_id = isset($_POST['ac_id'])? decrypt_string($_POST['ac_id']): false;

	$query_select_student=mysqli_query($con,"SELECT * FROM advertisement_client where ac_email='".$ac_email."'");
	if(mysqli_num_rows($query_select_student)>0)
	{

		$query_update_mysql_adv_client=mysqli_query($con,"update advertisement_client set ac_name='{$ac_name}', ac_address='{$ac_address}', ac_phone='{$ac_phone}' where ac_id='".$ac_id."'");
		if($query_update_mysql_adv_client)
		{			
			$message_success .=constant('TI_MESSAGE_ADVERTISEMENT_CLIENTN_SUCCESSFULLY_EDIT');
		}
		else
		{
			$error .=  constant('TI_MESSAGE_ADVERTISEMENT_CLIENTN_EDIT_ERROR');
		}
		
	}
	else
	{	
		$query_update_mysql_adv_client=mysqli_query($con,"update advertisement_client set ac_name='{$ac_name}', ac_address='{$ac_address}', ac_phone='{$ac_phone}',ac_email='{$ac_email}' where ac_id='".$ac_id."'");
		
		if($query_update_mysql_adv_client)
		{			
			$message_success .=constant('TI_MESSAGE_ADVERTISEMENT_CLIENTN_SUCCESSFULLY_EDIT');
		}
		else
		{
			$error .=  constant('TI_MESSAGE_ADVERTISEMENT_CLIENTN_EDIT_ERROR');
		}
	}		
		
	
	
}
if($_GET['acid']!="")
{
	$ac_id=decrypt_string($_GET['acid']);
	$query_result_client=mysqli_fetch_array(mysqli_query($con,"select * from advertisement_client where ac_id='".$ac_id."'"));

	
}
?>
		
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-male"></i><?php echo constant('TI_MAIN_HEADING_ADVERTISEMNT_CLIENT');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_ADVERTISEMNT_CLIENT');?></a>
					</li>
				</ul>
				<div style="float:right;margin-top:3px;margin-right:3px"><a href="advertisement-client.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>
			</div>
	<div class="box-content padded">
		<div class="tab-content">        
			<?php include("message.php");?>
			<div class="tab-pane active" id="add" style="padding: 5px">
				<form method="post" action="" class="form-horizontal validatable" enctype="multipart/form-data">
                      <div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_CLIENT_CLIENT_NAME');?></label>
								<div class="controls">						
								<input type="text" class="validate[required]" name="ac_name" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_CLIENT_CLIENT_NAME');?>" value="<?php echo $query_result_client['ac_name']?>"/>						
								</div>
							</div>
						</div>
						<div class="padded"> 
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_TABLE_HEADING_CLIENT_ADDRESS');?></label>
                                <div class="controls">
                                    <div class="box closable-chat-box">
                                        <div class="box-content">
											<div class="chat-message-box">
											<textarea name="ac_address" id="" rows="5" placeholder="<?php echo constant('TI_LABEL_ADVERTISEMENT_CLIENT_CLIENT_ADDRESS') ?>"><?php echo $query_result_client['ac_address']?></textarea>
											</div>
                                        </div>
                                    </div>
                                </div>
                            </div>	

						</div>

						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_CLIENT_CLIENT_PHONE');?></label>
								<div class="controls">						
								<input type="text" class="" name="ac_phone" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_CLIENT_CLIENT_PHONE') ?>" value="<?php echo $query_result_client['ac_phone']?>"/>						
								</div>
							</div>
						</div>

						<div class="padded">                   
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_CLIENT_EMAIL');?></label>
								<div class="controls">
									<input type="text" class="validate[required,custom[email]]" name="ac_email" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_CLIENT_EMAIL') ?>" value="<?php echo $query_result_client['ac_email']?>"/>
								</div>
							</div>
						</div>		

                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_ADVERTISEMENT_EDIT_CLIENT');?> </button>
							<input type="hidden" value="Update_setting" name="submit">
							<input type="hidden" value="<?php echo $_GET['acid'];?>" name="ac_id">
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
</html>