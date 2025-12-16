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


if(isset($_POST['submit'])) 
{

	//print_R($_POST);exit;
	$ads_position = isset($_POST['ads_position'])? $_POST['ads_position']: false;	
	$ads_title = isset($_POST['ads_title'])? $_POST['ads_title']: false;	
	$ads_start_date = isset($_POST['ads_start_date'])? $_POST['ads_start_date']: false;
	$ads_end_date = isset($_POST['ads_end_date'])? $_POST['ads_end_date']: false;	
	$ac_url = isset($_POST['ac_url'])? $_POST['ac_url']: false;	
	$ads_type = isset($_POST['ads_type'])? $_POST['ads_type']: false;	
	$ads_text_advertiesment = isset($_POST['ads_text_advertiesment'])? $_POST['ads_text_advertiesment']: false;
	$ac_id = isset($_POST['ac_id'])? decrypt_string($_POST['ac_id']): false;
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
		$query_adv = mysqli_query($con,"INSERT INTO advertisements (ads_position, ads_title, ads_start_date, ads_end_date, ac_url, ads_type, ads_text_advertiesment,ac_id,ads_status) VALUES('{$ads_position}', '{$ads_title}','{$start_dat_create}', '{$end_date_create}', '{$ac_url}', '{$ads_type}','{$ads_text_advertiesment}','{$ac_id}','1')");
		if($query_adv)
		{			
			$message_success .=constant('TI_MESSAGE_ADVERTISEMENT_SUCCESSFULLY_ADD');
		}
		else
		{
			$error .=  constant('TI_MESSAGE_ADVERTISEMENT_ADD_ERROR');
		}


	}
	else
	{
		$query_adv = mysqli_query($con,"INSERT INTO advertisements (ads_position, ads_title, ads_start_date, ads_end_date, ac_url, ads_type, ac_id,ads_status) VALUES('{$ads_position}', '{$ads_title}','{$start_dat_create}', '{$end_date_create}', '{$ac_url}', '{$ads_type}','{$ac_id}','1')");
		$lastinsert_id=mysqli_insert_id($con);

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
						$query_update_general_setting_certificate_logo=mysqli_query($con,"update advertisements set ads_image='".$file_upload_name."' where advs_id='".$lastinsert_id."' and ac_id='".$ac_id."'");
					}
				}
			}		
		}


		if($query_adv)
		{			
			$message_success .=constant('TI_MESSAGE_ADVERTISEMENT_SUCCESSFULLY_ADD');
		}
		else
		{
			$error .=  constant('TI_MESSAGE_ADVERTISEMENT_ADD_ERROR');
		}
	}
}
if(isset($_GET['acid']))
{
	$ac_id=decrypt_string($_GET['acid']);
	$query_client_ads=mysqli_fetch_array(mysqli_query($con,"select * from advertisement_client where ac_id='".$ac_id."'"));	
}
?><div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                       <i class="fab fa-adversal"></i>
                        <?php echo constant('TI_MAIN_HEADING_ADVERTISEMNT');?><?php echo $query_client_ads['ac_name']?> </h3>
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
				<?php echo constant('TI_SUB_HEADING1_ADVERTISEMNT');?>                	</a></li>
				<li>
				<a href="#add" data-toggle="tab"><i class="icon-plus"></i>
				<?php echo constant('TI_SUB_HEADING2_ADVERTISEMNT');?>              	</a></li>
				</ul>
				<div style="float:right;margin-top:3px;margin-right:3px"><a href="advertisement-client.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>
				</div>
	<div class="box-content padded">
		<div class="tab-content">
           
            <div class="tab-pane box active" id="list">
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                	<thead>
                		<tr>
							<th><div><?php echo constant('TI_TABLE_HEADING_ADVERTISEMENT_TITLE') ?></div></th>
							<th><div><?php echo constant('TI_TABLE_HEADING_ADVERTISEMENT_POSITION') ?></div></th>
							<th><div><?php echo constant('TI_TABLE_HEADING_ADVERTISEMENT_TYPE') ?></div></th>								
							<th><div><?php echo constant('TI_TABLE_HEADING_ADVERTISEMENT_START_DATE') ?></div></th> 							
							<th><div><?php echo constant('TI_TABLE_HEADING_ADVERTISEMENT_END_DATE') ?></div></th> 
							
                    		<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
						</tr>
					</thead>
                    <tbody>
					<?php 
						$query=mysqli_query($con,"select * from advertisements where ac_id='".$ac_id."'");
						$i=0;
						while($row=mysqli_fetch_array($query))
						{ 
						?>
								<tr>
								<td><?php echo $row['ads_title']?></td>
								<td><?php echo $row['ads_position']?></td>
								<td><?php echo $row['ads_type']?></td>
								<td><?php 
									echo date_convert_fech($row['ads_start_date']);
								?></td>
								<td><?php 									
								echo date_convert_fech($row['ads_end_date']);				
								?></td>			
								<td align="center">
								<?php
									if($row['ads_status']==1)
									{?>														

									<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('advertisement-status.php?adid=<?php echo encrypt_string($row['advs_id']);?>&acid=<?php echo $_GET['acid'];?>')" class="btn btn-green btn-small"rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
									<?php }
									else
									{?>														

									<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('advertisement-status.php?adid=<?php echo encrypt_string($row['advs_id']);?>&acid=<?php echo $_GET['acid'];?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
									<?php }?>									
								
								
								<a data-toggle="modal" href="advertisement-edit.php?adid=<?php echo encrypt_string($row['advs_id']);?>&acid=<?php echo $_GET['acid'];?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

								<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('advertisement-delete.php?adid=<?php echo encrypt_string($row['advs_id']);?>&acid=<?php echo $_GET['acid'];?>')" class="btn btn-red btn-small"rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>			

							

								</td>
								</tr>
						<?php } ?>
                                
							</tbody>
                </table>
			</div>
           
			<div class="tab-pane box" id="add" style="padding: 5px">
               <div class="box-content">
                  <form action="<?php $PHP_SELF ?>" method="post" enctype="multipart/form-data" class="form-horizontal validatable" target="_top">
						
						<div class="padded">       
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_POSTION');?></label>
                                <div class="controls">
									<select name="ads_position" class="chzn-select" >
									<option><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_POSITION');?></option> 
									<option value="top"><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_POSITION_DASKBOARD_TOP');?></option>
									<option value="middle"><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_POSITION_DASKBOARD_MIDDLE');?></option>
									<option value="bottom"><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_POSITION_DASKBOARD_BOTTOM');?></option>
								                         
                                    </select>
                                </div>
                            </div>
						</div>
								
					
						
						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_TITLE');?></label>
								<div class="controls">						
								<input type="text" class="validate[required]" name="ads_title" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_TITLE');?>"/>	
								</div>
							</div>
						</div>
						<div class="padded"> 
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_START_DATE');?></label>
                                <div class="controls">
                                    <input type="text" name="ads_start_date"  class="validate[required,custom[dateFormat]] datepicker" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_START_DATE');?>"/>
                                </div>
                            </div>	

						</div>
						<div class="padded"> 
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_END_DATE');?></label>
                                <div class="controls">
                                    <input type="text" name="ads_end_date"  class="validate[required,custom[dateFormat]] datepicker" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_END_DATE');?>"/>
                                </div>
                            </div>	

						</div>


						<div class="padded">       
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_URL');?></label>
								<div class="controls">						
								<input type="text" class="" name="ac_url" placeholder="<?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_URL') ?>"/>						
								</div>
							</div>
						</div>
						<div class="padded">       
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_AD_TYPE');?></label>
                                <div class="controls">
									<select name="ads_type" class="chzn-select" >
									<option><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_ADTYPE');?></option> 
									<option value="image"><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_ADTYPE_IMAGE');?></option>
									<option value="text"><?php echo constant('TI_ADVERTISEMENT_DROPDOWN_ADTYPE_TEXT');?></option>
									                        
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
												<textarea name="ads_text_advertiesment" rows="5" placeholder="<?php constant('TI_PLACEHOLDER_ADVERTISEMENT_AD_TEXT');?>"></textarea>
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
											<?php echo constant('TI_LABEL_ADVERTISEMENT_OROR');?>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="padded"> 
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_ADVERTISEMENT_AD_IMAGE');?></label>
                                <div class="controls" style="width:210px;">
                                    <input type="file" class="" name="ads_image" id="imgInp" /><br><b><?php echo constant('TI_PLACEHOLDER_ADVERTISEMENT_AD_IMAGE');?></b>
                                </div>
                            </div>
						</div>
						

                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_ADVERTISEMENT_ADD');?></button>
							<input type="hidden" value="Add new Advertisement" name="submit">
							<input type="hidden" value="<?php echo $_GET['acid'];?>" name="ac_id">

					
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