<?php
include('include/configure.php');
if(!in_array("15.4", $explode_permistion))//100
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

	$our_team_name = isset($_POST['our_team_name'])? $_POST['our_team_name']: false;
	$our_team_position = isset($_POST['our_team_position'])? $_POST['our_team_position']: false;
	$our_team_desc = isset($_POST['our_team_desc'])? $_POST['our_team_desc']: false;
	$our_team_googleplus_url = isset($_POST['our_team_googleplus_url'])? $_POST['our_team_googleplus_url']: false;	
	$our_team_facebook_url = isset($_POST['our_team_facebook_url'])? $_POST['our_team_facebook_url']: false;
	$our_team_twitter_url = isset($_POST['our_team_twitter_url'])? $_POST['our_team_twitter_url']: false;

	$query = "INSERT INTO our_team(our_team_name, our_team_position, our_team_desc, our_team_googleplus_url, our_team_facebook_url, our_team_twitter_url, our_team_status, our_team_img) VALUES ('".$our_team_name."', '".$our_team_position."', '".$our_team_desc."', '".$our_team_googleplus_url."', '".$our_team_facebook_url."', '".$our_team_twitter_url."', '1', '')";
	$query_team = mysqli_query($con,$query);
	$lastinsert_id=mysqli_insert_id($con);
	
	if($_FILES['our_team_img']['name']!="")
	{	
		//$current_date_1=date("Y-m-d");
		$current_time_1=date("Y_m_d_h_i_s");
		$filename_1 = $current_time_1.'_'.$_FILES['our_team_img']['name'];
		$img_dir_1="../images/img/our_team/";
		
		
		$img_1 = explode('.', $_FILES['our_team_img']['name']);	
		$img_type_1=$img_1[1];//image type(like jpg.png,gif,bmp)
		$extension_type_1 = strtolower($img_type_1);

		if(in_array($extension_type_1 , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type_1=='jpg' || $extension_type_1=='jpeg' || $extension_type_1=='gif' || $extension_type_1=='png' || $extension_type_1=='bmp')
			{
				$originalImage_1=$img_dir_1.$filename_1;
				$fileupload_1=move_uploaded_file ($_FILES['our_team_img']['tmp_name'],$originalImage_1);
				if($fileupload_1)
				{
					$query_update_our_team_img=mysqli_query($con,"update our_team set our_team_img='".$filename_1."' where our_team_id='".$lastinsert_id."'");
				}
			}
		}
		
	}
	if($query_team)
	{
		$message_success .=constant('TI_MESSAGE_WEB_TEAM_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_WEB_TEAM_ERROR');
	} 	 
}


?>
	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-users"></i>
                        <?php echo constant('TI_MAIN_HEADING_WEB_TEAM');?> </h3>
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
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_WEB_TEAM');?></a>
							</li>
							<li>
								<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_WEB_TEAM');?></a>
							</li>
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>
											<th><div><?php echo constant('TI_TABLE_HEADING_WEB_TEAM_NAME');?></div></th> 
											<th><div><?php echo constant('TI_TABLE_HEADING_WEB_TEAM_DESIGNATION');?></div></th>				
											<th><div><?php echo constant('TI_TABLE_HEADING_WEB_TEAM_IMAGE');?></div></th>					
											<th><div><?php echo constant('TI_TABLE_HEADING_WEB_TEAM_DESCRIPTION');?></div></th>
											 
											<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
										</tr>
									</thead>
									<tbody>
									<?php 
									$query=mysqli_query($con,"SELECT * from our_team");
									while($row=mysqli_fetch_array($query))
									{												
									?>
										<tr>
										<td><?php echo $row['our_team_name'];?></td>
										<td><?php echo $row['our_team_position'];?></td>
										<td>
										<?php if(!empty($row['our_team_img'])){?>
										<img src="../images/img/our_team/<?php echo $row['our_team_img'];?>" >
										<?php } ?>
										</td>
																						
										<td><?php echo substr($row['our_team_desc'],0,150);?></td>
										
										<td align="center">
										<?php
										if($row['our_team_status']=='1')
										{?>														

										<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('team-status.php?tid=<?php echo encrypt_string($row['our_team_id']);?>')"  class="btn btn-green btn-small" rel="tooltip" 				data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
										<?php }
										else
										{?>														

										<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('team-status.php?tid=<?php echo encrypt_string($row['our_team_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
										<?php }?>	
										<a data-toggle="modal" href="team-edit.php?tid=<?php echo encrypt_string($row['our_team_id']); ?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

										<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('team-delete.php?tid=<?php echo encrypt_string($row['our_team_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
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
													<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_NAME');?></label>
													<div class="controls">
														<input type="text" class="validate[required]" name="our_team_name" placeholder="<?php echo constant('TI_PLACEHOLDER_WEB_TEAM_NAME');?>">
													</div>
												</div>
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_DESIGNATION');?></label>
													<div class="controls">
														<input type="text" class="validate[required]" name="our_team_position" placeholder="<?php echo constant('TI_PLACEHOLDER_WEB_TEAM_DESIGNATION');?>">
													</div>
												</div>
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_ABOUT_YOUR_SELF');?></label>
													<div class="controls">	
														<div class="box closable-chat-box">
															<div class="box-content">
																<div class="chat-message-box">
																	<textarea name="our_team_desc" id="post_content" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_WEB_TEAM_ABOUT_YOUR_SELF');?>"></textarea>
																</div>
															</div>
														</div>

													</div>
												</div>
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_ABOUT_AVATAR');?></label>
													<div class="controls">
														<input type="file" name="our_team_img">
													</div>
												</div>
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_GOOGLE');?></label>
													<div class="controls">
														<input type="text" name="our_team_googleplus_url" placeholder="<?php echo constant('TI_PLACEHOLDER_WEB_TEAM_GOOGLE');?>">
													</div>
												</div>
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_FACEBOOK');?></label>
													<div class="controls">
														<input type="text" name="our_team_facebook_url" placeholder="<?php echo constant('TI_PLACEHOLDER_WEB_TEAM_FACEBOOK');?>">
													</div>
												</div>
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_WEB_WEB_TEAM_TWITTER');?></label>
													<div class="controls">
														<input type="text"  name="our_team_twitter_url" placeholder="<?php echo constant('TI_PLACEHOLDER_WEB_TEAM_TWITTER');?>">
													</div>
												</div>
												
												
												
												
											</div>
											<div class="form-actions">
												<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_WEB_TEAM_PUBLISH_POST');?></button>
												<input type="hidden" value="Add Post" name="submit">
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

<!-----------HIDDEN MODAL FORM - COMMON IN ALL PAGES ------>
<div id="modal-form" class="modal hide fade">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <div id="modal-tablesLabel" style="color:#fff; font-size:16px;">&nbsp; </div>
	</div>
    <div class="modal-body" id="modal-body"><?php echo constant('TI_LOADING_DATA');?></div>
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
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_WEB_TEAM_DELETE');?></div>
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
function modal(param1 ,param2 ,param3)
{
	document.getElementById('modal-body').innerHTML = 
		'<iframe id="frame1" src="category-edit.php?c_id='+param2+'" width="100%" height="100%" frameborder="0"></iframe>';
	document.getElementById('modal-tablesLabel').innerHTML = param1.replace("_"," ");
}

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