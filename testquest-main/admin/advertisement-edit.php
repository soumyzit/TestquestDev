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


if(isset($_POST['submit']) and isset($_POST['advs_id'])) 
{

	//print_R($_POST);exit;
	$ads_position = isset($_POST['ads_position'])? $_POST['ads_position']: false;	
	$ads_title = isset($_POST['ads_title'])? $_POST['ads_title']: false;	
	$ads_start_date = isset($_POST['ads_start_date'])? $_POST['ads_start_date']: false;
	$ads_end_date = isset($_POST['ads_end_date'])? $_POST['ads_end_date']: false;	
	$ac_url = isset($_POST['ac_url'])? $_POST['ac_url']: false;	
	$ads_type = isset($_POST['ads_type'])? $_POST['ads_type']: false;	
	$ads_text_advertiesment = isset($_POST['ads_text_advertiesment'])? $_POST['ads_text_advertiesment']: false;
	$advs_id = isset($_POST['advs_id'])? decrypt_string($_POST['advs_id']): false;

	if($ads_start_date!="")
	{
		$start_dat_create=date_convert($ads_start_date);
	}

	if($ads_end_date!="")
	{
		$end_date_create=date_convert($ads_end_date);
	}

	if($ads_type=='text')
	{
		$query_adv = mysqli_query($con,"update advertisements set ads_position='".$ads_position."', ads_title='".$ads_title."', ads_start_date='".$start_dat_create."', ads_end_date='".$end_date_create."', ac_url='".$ac_url."', ads_type='".$ads_type."', ads_text_advertiesment='".$ads_text_advertiesment."' where advs_id='".$advs_id."'");
		if($query_adv)
		{			
			$message_success .=constant('TI_MESSAGE_ADVERTISEMENT_SUCCESSFULLY_EDIT');
		}
		else
		{
			$error .=  constant('TI_MESSAGE_ADVERTISEMENT_EDIT_ERROR');
		}


	}
	else
	{

		$query_adv = mysqli_query($con,"update advertisements set ads_position='".$ads_position."', ads_title='".$ads_title."', ads_start_date='".$start_dat_create."', ads_end_date='".$end_date_create."', ac_url='".$ac_url."', ads_type='".$ads_type."' where advs_id='".$advs_id."'");	

		if($_FILES['ads_image']['name']!="")
		{
		
			$img_dir="../addimages/";	
		
			$img = explode('.', $_FILES['ads_image']['name']);	
			$img_type=$img[1];//image type(like jpg.png,gif,bmp)
			$extension_type = strtolower($img_type);

			if(in_array($extension_type , array('jpg','jpeg', 'gif', 'png', 'bmp')))
			{
				if($extension_type=='jpg' || $extension_type=='jpeg' || $extension_type=='gif' || $extension_type=='png' || $extension_type=='bmp')	
				{
					$current_date_time=date("Y-m-d-G-i-s");//date and time
					$file_upload_name=$current_date_time.'_'.$_FILES['ads_image']['name'];
					$originalImage=$img_dir.$file_upload_name;
					$fileupload=move_uploaded_file ($_FILES['ads_image']['tmp_name'],$originalImage);
					if($fileupload)
					{
						$query_update_general_setting_certificate_logo=mysqli_query($con,"update advertisements set ads_image='".$file_upload_name."' where advs_id='".$advs_id."'");
					}
				}
			}		
		}


		if($query_adv)
		{			
			$message_success .=constant('TI_MESSAGE_ADVERTISEMENT_SUCCESSFULLY_EDIT');
		}
		else
		{
			$error .=  constant('TI_MESSAGE_ADVERTISEMENT_EDIT_ERROR');
		}
	}
}
if(isset($_GET['adid']))
{
	$advs_id=decrypt_string($_GET['adid']);
	$query_ads=mysqli_fetch_array(mysqli_query($con,"select * from advertisements where advs_id='".$advs_id."'"));		
	$s_date=date_convert_fech_calender($query_ads['ads_start_date']);
	$e_date=date_convert_fech_calender($query_ads['ads_end_date']);
}
?><div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="icon-male"></i>
                        <?php echo constant('TI_MAIN_HEADING_ADVERTISEMNT');?></h3>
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
				<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i> 
				<?php echo constant('TI_SUB_HEADING3_ADVERTISEMNT');?>                	</a></li>
				
				</ul>
				</div>
	<div class="box-content padded">
		<div class="tab-content">
           
            <div class="tab-pane box active" id="list">
                <div class="box-content">
                  <form action="<?php $PHP_SELF ?>" method="post" enctype="multipart/form-data" class="form-horizontal validatable" target="_top">
						
						<div class="padded">       
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_POSTION');?></label>
                                <div class="controls">
									<select name="ads_position" class="chzn-select" >
									<option><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_POSITION');?></option> 
									<option value="top" <?php if($query_ads['ads_position']=='top'){echo 'selected="selected"';}?>><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_POSITION_DASKBOARD_TOP');?></option>

									<option value="middle" <?php if($query_ads['ads_position']=='middle'){echo 'selected="selected"';}?>><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_POSITION_DASKBOARD_MIDDLE');?></option>

									<option value="bottom" <?php if($query_ads['ads_position']=='bottom'){echo 'selected="selected"';}?>><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_POSITION_DASKBOARD_BOTTOM');?></option>
									<!-- <option value="leftp"><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_POSITION_DASKBOARD_LEFTP');?></option> -->                          
                                    </select>
                                </div>
                            </div>
						</div>
								
					
						
						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_TITLE');?></label>
								<div class="controls">						
								<input type="text" class="validate[required]" name="ads_title" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_TITLE');?>" value="<?php echo $query_ads['ads_title'];?>"/>	
								</div>
							</div>
						</div>
						<div class="padded"> 
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_START_DATE');?></label>
                                <div class="controls">
                                    <input type="text" name="ads_start_date"  class="validate[required,custom[dateFormat]] datepicker" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_START_DATE');?>" value="<?php echo $s_date;?>"/>
                                </div>
                            </div>	

						</div>
						<div class="padded"> 
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_END_DATE');?></label>
                                <div class="controls">
                                    <input type="text" name="ads_end_date"  class="validate[required,custom[dateFormat]] datepicker" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_END_DATE');?>" value="<?php echo $e_date;?>"/>
                                </div>
                            </div>	

						</div>


						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_URL');?></label>
								<div class="controls">						
								<input type="text" class="" name="ac_url" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_URL') ?>" value="<?php echo $query_ads['ac_url'];?>"/>						
								</div>
							</div>
						</div>
						<div class="padded">       
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_AD_TYPE');?></label>
                                <div class="controls">
									<select name="ads_type" class="chzn-select" >
									<option><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_ADTYPE');?></option> 
									<option value="image" <?php if($query_ads['ads_type']=='image'){echo 'selected="selected"';}?>><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_ADTYPE_IMAGE');?></option>

									<option value="text" <?php if($query_ads['ads_type']=='text'){echo 'selected="selected"';}?>><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_ADTYPE_TEXT');?></option>
									                        
                                    </select>
                                </div>
                            </div>
						</div>
						
						<div class="padded"> 
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_AD_TEXT');?></label>
								<div class="controls">
									<div class="box closable-chat-box">
										<div class="box-content">
											<div class="chat-message-box">
												<textarea name="ads_text_advertiesment" rows="5" placeholder="<?php constant('TI_PLACEHOLDER_ADVERTISEMENT_AD_TEXT');?>"><?php echo $query_ads['ads_text_advertiesment'];?></textarea>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="padded"> 
							<div class="control-group">
								
								<div class="controls">
									<div class="box closable-chat-box">
										<div class="box-content">
											OR
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="padded"> 
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_AD_IMAGE');?></label>
                                <div class="controls" >
                                    <input type="file" class="" name="ads_image" id="imgInp" /><br><b><?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_AD_IMAGE');?></b>
									<br>

									<?php
									
										
										if($query_ads['ads_image']!='NULL'){?>
										<img src="../addimages/<?php echo $query_ads['ads_image'];?>">
									<?php } ?>
                                </div>

                            </div>
						</div>
						

                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_ADVERTISEMENT_EDIT');?></button>
							<input type="hidden" value="Add new Advertisement" name="submit">
							<input type="hidden" value="<?php echo $_GET['adid'];?>" name="advs_id">


							<a href="advertisement.php?acid=<?php echo $_GET['acid']?>" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>

					
                        </div>
                    </form>                           
                </div>                
			</div>
           
			
			
		</div>
	</div>
</div>            </div>       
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
        <!-- <button class="btn btn-gray" onclick="custom_print('frame1')"><?php echo constant('TI_PRINT');?></button> -->
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
    </div>
</div>

<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_ADV_DELETE');?></div>
    <div class="modal-footer">
    	<a href="" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>


<div id="modal-status-active" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STATUS_DATA_ACTIVE');?></div>
    <div class="modal-footer">
    	<a href="category_status.php?c_id=<?php echo $row['c_id'];?>" id="active_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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
    	<a href="category_status.php?c_id=<?php echo $row['c_id'];?>" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>
<script>
function modal_delete(param1)
{
	document.getElementById('delete_link').href = param1;
}

function modal_view_student_profile(param1,param2 ) 
{
	document.getElementById('modal-body-question').innerHTML = 
		'<iframe id="frame1" src="viewstudent.php?student_id='+param2+'" width="100%" height="400" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel_question').innerHTML = param1.replace("_"," ");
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