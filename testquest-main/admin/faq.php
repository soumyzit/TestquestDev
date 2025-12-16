<?php
include('include/configure.php');
if(!in_array("15.2.6", $explode_permistion))//100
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

	$faq_question = isset($_POST['faq_question'])? $_POST['faq_question']: false;
	$faq_answer = isset($_POST['faq_answer'])? $_POST['faq_answer']: false;
	$faq_status=1;


	$query_insert_notice = mysqli_query($con,"INSERT INTO faq (faq_question,faq_answer,faq_status) VALUES('".$faq_question."','".$faq_answer."','".$faq_status."')");
	$lastinsert_id=mysqli_insert_id($con);

	if($query_insert_notice)
	{
		$message_success .= constant('TI_MESSAGE_FAQ_SUCCESSFULLY');
	}
	else
	{
		$error .= constant('TI_MESSAGE_FAQ_ERROR');
		
	}
}

?><div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-question"></i>
                        <?php echo constant('TI_MAIN_HEADING_FAQ');?> </h3>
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
				<?php echo constant('TI_SUB_HEADING1_FAQ');?>	</a></li>
			<li>
            	<a href="#add" data-toggle="tab"><i class="icon-plus"></i>
					     <?php echo constant('TI_SUB_HEADING2_FAQ');?></a></li>
		</ul>
        
	</div>
	<div class="box-content padded">
		<div class="tab-content">
            <div class="tab-pane box active" id="list">
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                	<thead>
                		<tr>                    		
							<th><div><?php echo constant('TI_TABLE_HEADING_FAQ_QUESTION');?></div></th> 
							<th><div><?php echo constant('TI_TABLE_HEADING_FAQ_ANSWER');?></div></th> 
                    		<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
						</tr>
					</thead>
                    <tbody>
							<?php 

								$query=mysqli_query($con,"SELECT * from faq");
								$i=0;
								while($row=mysqli_fetch_array($query))
								{ 
									$i++;
										
							?>
								<tr>
								
								<td style="max-width:500px"><?php echo $row['faq_question'];?> </td>
								<td style="max-width:500px"><?php echo $row['faq_answer'];?> </td>
								

								<td align="center">
								<?php
									if($row['faq_status']==1)
									{?>														

									<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('faq-status.php?fid=<?php echo encrypt_string($row['faq_id']);?>')" class="btn btn-green btn-small" rel="tooltip" 				data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
									<?php }
									else
									{?>														

									<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('faq-status.php?fid=<?php echo encrypt_string($row['faq_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
									<?php }?>	


								<a data-toggle="modal" href="faq-edit.php?fid=<?php echo encrypt_string($row['faq_id']);?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>


								<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('faq-delete.php?fid=<?php echo encrypt_string($row['faq_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
								
								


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
                                <label class="control-label"><?php echo constant('TI_LABEL_FAQ_QUESTION');?> </label>
                                <div class="controls">
									<input type="text" class="validate[required]" name="faq_question" placeholder="<?php echo constant('TI_PLACEHOLDER_FAQ_QUESTION');?>"/>

							
                                </div>
                            </div>
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_FAQ_ANSWER');?></label>
                                <div class="controls">
                                     <div class="box closable-chat-box">
                                        <div class="box-content">
											<textarea  name="faq_answer" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_FAQ_ANSWER');?>"></textarea>
											<script>
											 CKEDITOR.replace( "faq_answer");
											 CKEDITOR.config.allowedContent = true;
											</script> 
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                           
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_FAQ_ADD');?></button>
							<input type="hidden" value="Add new FAQ" name="submit">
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
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_FAQ_POPUP_FAQ_DELETE');?></div>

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
    	<a href="#" id="active_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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
    	<a href="#" id="deactive_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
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