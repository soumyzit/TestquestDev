<?php
include('include/configure.php');
if(!in_array("12", $explode_permistion))//100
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

	$notice_date = isset($_POST['notice_date'])? $_POST['notice_date']: false;	
	if($notice_date!="")
	{
		$notice_date_from=date_convert($notice_date);		
	}

	$query_insert_notice = mysqli_query($con,"INSERT INTO notice (notice_status, center_id, admin_id, notice_date) VALUES('1', '0', '".$_SESSION['admin_id']."', '".$notice_date_from."')");
	$lastinsert_id=mysqli_insert_id($con);
	if($query_insert_notice)
	{
		for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
		{
			$query_insert_notice_desc = mysqli_query($con,"INSERT INTO notice_description (notice_id, languages_id, notice_subject, notice) VALUES('".$lastinsert_id."','".$languages[$i]['id']."','".mysqli_real_escape_string($con,$_POST['notice_subject'][$languages[$i]['id']])."','".mysqli_real_escape_string($con,$_POST['notice'][$languages[$i]['id']])."')");     
		}
		if($query_insert_notice)
		{
			$message_success .= constant('TI_MESSAGE_NOTICE_SUCCESSFULLY');
		}
		else
		{
			$error .= constant('TI_MESSAGE_NOTICE_ERROR');
			
		}
	}
	else
	{
		$error .= constant('TI_MESSAGE_NOTICE_ERROR');
	}
	
		
}

?>
	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-comment-dots"></i>
                        <?php echo constant('TI_MAIN_HEADING_NOTICE');?> </h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid padded">
			<div class="box">
			<?php include("message.php");?>
				<div class="box-header">    
					<ul class="nav nav-tabs nav-tabs-left">
						<li class="active"><a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_NOTICE');?>	</a></li>
						<li><a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_NOTICE');?></a></li>
					</ul>        
				</div>
	<div class="box-content padded">
		<div class="tab-content">
            <div class="tab-pane box active" id="list">
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                	<thead>
                		<tr>
                    		
							<th><div><?php echo constant('TI_TABLE_HEADING_NOTICE_NOTICE_SUBJECT');?></div></th> 
							<th><div><?php echo constant('TI_TABLE_HEADING_NOTICE_DATE');?></div></th>
                    		<th><div><?php echo constant('TI_TABLE_HEADING_NOTICE_NOTICE');?></div></th> 				
                    		<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
						</tr>
					</thead>
                    <tbody>
							<?php 

								$query=mysqli_query($con,"SELECT notice.notice_id, notice.notice_date, notice.notice_status, notice.admin_id, notice_description.notice_subject, notice_description.notice, notice_description.languages_id FROM notice INNER join notice_description ON notice.notice_id = notice_description.notice_id where languages_id='".$_SESSION['admin_languages_id']."' and notice.admin_id='".$_SESSION['admin_id']."'");
								$i=0;
								while($row=mysqli_fetch_array($query))
								{ 
									$i++;
										
							?>
								<tr>
								
								<td style="max-width:500px"><?php echo $row['notice_subject'];?> </td>
								<td><?php echo date_convert_fech($row['notice_date']);?></td>
								<td style="max-width:500px"><?php echo $row['notice'];?> </td>		
								<td align="center">
								<?php
								if($row['notice_status']==1)
								{?>														

								<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('notice-status.php?nid=<?php echo encrypt_string($row['notice_id']);?>')" class="btn btn-green btn-small" rel="tooltip"	data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
								<?php }
								else
								{?>														

								<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('notice-status.php?nid=<?php echo encrypt_string($row['notice_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
								<?php }?>	
								<a data-toggle="modal" href="notice-edit.php?nid=<?php echo encrypt_string($row['notice_id']);?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

								<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('notice-delete.php?nid=<?php echo encrypt_string($row['notice_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
								
								<a data-toggle="modal" href="notice-for-student.php?nid=<?php echo encrypt_string($row['notice_id']);?>" 
								class="btn btn-sea btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_NOTICE_STUDENT');?>"><i class="fas fa-user-graduate"></i></a>								

								<a data-toggle="modal" href="notice-for-center.php?nid=<?php echo encrypt_string($row['notice_id']);?>" class="btn btn-black btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_NOTICE_CENTER');?>"><i class="fas fa-university"></i></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_NOTICE_NOTICE_SUBJECT');?> </label>
                                <div class="controls">
								<?php
								for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
								{
								?>                                   

									<input type="text" class="validate[required]" name="notice_subject[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_NOTICE_SUBJECT');?>"/>&nbsp;&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>


								<?php } ?>
                                </div>
                            </div>						                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_NOTICE_DATE');?></label>
                                <div class="controls">
                                    <input type="text" name="notice_date"  class="validate[required,custom[dateFormat]] datepicker" placeholder="<?php echo constant('TI_PLACEHOLDER_NOTICE_DATE');?>"/>
                                </div> 
                            </div>

                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_NOTICE_NOTICE');?></label>
                                <div class="controls">
                                     <div class="box closable-chat-box">
                                        <div class="box-content">
											<?php
											for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
											{
											?>  
											<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
											<div class="chat-message-box">

											<textarea rows="5" cols="50" name="notice[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_NOTICE_NOTICE');?>"></textarea>
											</div>	<br/>
											<?php } ?>                                             
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                           
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_NOTICE_ADD_NOTICE');?></button>
							<input type="hidden" value="Add new notice" name="submit">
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
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_NOTICE_DELETE');?></div>

    <div class="modal-footer">
    	<a href="#" id="delete_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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