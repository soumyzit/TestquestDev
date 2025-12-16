<?php
include('include/configure.php');
if(!in_array("15.3.2", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';
if (isset($_POST['submit'])) 
{ 
	$fontawesome_icon = isset($_POST['fontawesome_icon'])? $_POST['fontawesome_icon']: false;	
	$title = isset($_POST['title'])?  mysqli_real_escape_string($con,$_POST['title']): false;	
	$story_year = isset($_POST['story_year'])? $_POST['story_year']: false;	
	$smalltext = isset($_POST['smalltext'])?  mysqli_real_escape_string($con,$_POST['smalltext']): false;	
	$query_insert_story = mysqli_query($con,"INSERT INTO about_story (story_fontawesome_icon,story_title,story_year,story_smalltext,story_status) VALUES('".$fontawesome_icon."','".$title."','".$story_year."','".$smalltext."',1)");
	$lastinsert_id=mysqli_insert_id($con);
	if($query_insert_story)
	{
		$message_success .= constant('TI_MESSAGE_STORY_SUCCESSFULLY');
	}
	else
	{
		$error .= constant('TI_MESSAGE_STORY_ERROR');
		
	}
}

?>
	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-memory"></i>
                        <?php echo constant('TI_MAIN_HEADING_STORY');?> </h3>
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
							<?php echo constant('TI_SUB_HEADING1_STORY');?>	</a></li>
						<li>
							<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_STORY');?></a>
						</li>
					</ul>      
				</div>
				<div class="box-content padded">
					<div class="tab-content">
						<div class="tab-pane box active" id="list">
							<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
								<thead>
								<tr>                    		
									<th><div><?php echo constant('TI_TABLE_HEADING_STORY_TITLE');?></div></th> 
									<th><div><?php echo constant('TI_TABLE_HEADING_STORY_YEAR');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_STORY_STORY');?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_STORY_ICON');?></div></th> 
									<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
								</tr>
								</thead>
								 <tbody>
								<?php 
								$query=mysqli_query($con,"SELECT * from about_story");
								while($row=mysqli_fetch_array($query))
								{?>
								<tr>								
									<td style="max-width:500px"><?php echo $row['story_title'];?> </td>
									<td><?php echo $row['story_year'];?></td>
									<td><?php echo $row['story_smalltext'];?></td>
									<td style="max-width:500px">
									<?php if($row['story_fontawesome_icon']!=''){?>
										<i class="fas <?php echo $row['story_fontawesome_icon'];?> icon-5x"></i>
									<?php } ?>								
									</td>				
									<td align="center">
										<?php
										if($row['story_status']==1)
										{?>														

										<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('short-story-status.php?ssid=<?php echo encrypt_string($row['story_id']);?>')" class="btn btn-green btn-small" rel="tooltip" data-placement="top" data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
										<?php }
										else
										{?>														

										<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('short-story-status.php?ssid=<?php echo encrypt_string($row['story_id']);?>')" class="btn btn-gold btn-small" rel="tooltip" data-placement="top" data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
										<?php }?>	
								
								
										<a data-toggle="modal" href="short-story-edit.php?ssid=<?php echo encrypt_string($row['story_id']);?>" class="btn btn-gray btn-small" rel="tooltip" data-placement="top" data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

										<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('short-story-delete.php?ssid=<?php echo encrypt_string($row['story_id']);?>')" class="btn btn-red btn-small" rel="tooltip" data-placement="top" data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_STORY_ICON');?></label>
                                <div class="controls">
									<input type="text" class="validate[required]" name="fontawesome_icon" placeholder="<?php echo constant('TI_PLACEHOLDER_STORY_ICON');?>"/>
                                   
                                </div> 
                            </div>
						   <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STORY_TITLE');?> </label>
                                <div class="controls">

								<input type="text" class="validate[required]" name="title" placeholder="<?php echo constant('TI_PLACEHOLDER_STORY_TITLE');?>"/>
								
                                </div>
                            </div>	
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STORY_YEAR');?> </label>
                                <div class="controls">

								<input type="text" class="validate[required]" name="story_year" placeholder="<?php echo constant('TI_LABEL_STORY_YEAR');?>"/>
								
                                </div>
                            </div>		
                            

                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STORY_STORY');?></label>
                                <div class="controls">
                                     <div class="box closable-chat-box">
                                        <div class="box-content">
											<div class="chat-message-box">
											<textarea rows="5" cols="50" name="smalltext" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_STORY_STORY');?>"></textarea>
											</div>	
											                                             
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                           
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_STORY_ADD_STORY');?></button>
							<input type="hidden" value="Add new story" name="submit">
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
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STORY_POPUP_STORY_DELETE');?></div>

    <div class="modal-footer">
    	<a href="noticedelete.php?status=<?php echo $row['n_id'];?>" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>
<!-----------HIDDEN MODAL ACTIVE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-status-active" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STATUS_DATA_ACTIVE');?></div>
    <div class="modal-footer">
    	<a href="notice_status.php?n_id=<?php echo $row['n_id'];?>" id="active_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>
 <!-----------HIDDEN MODAL DEACTIVE CONFIRMATION - COMMON IN ALL PAGES ------>

<div id="modal-status-deactive" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_STATUS_DATA_DEACTIVE');?></div>
    <div class="modal-footer">
    	<a href="notice_status.php?n_id=<?php echo $row['n_id'];?>" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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