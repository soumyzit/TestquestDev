<?php
include('include/configure.php');
if(!in_array("15.2.2", $explode_permistion))//100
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

	$title = isset($_POST['title'])? $_POST['title']: false;	
	$smalltext = isset($_POST['smalltext'])? $_POST['smalltext']: false;	
	

	$query_insert_feacture = mysqli_query($con,"INSERT INTO feacture (title,smalltext,status,img_icon) VALUES('".$title."','".$smalltext."','1','')");
	$lastinsert_id=mysqli_insert_id($con);


	if($_FILES['img_icon']['name']!="")
	{	
		//$current_date_1=date("Y-m-d");
		$current_time_1=date("Y_m_d_h_i_s");
		$filename_1 = $current_time_1.'_'.$_FILES['img_icon']['name'];
		$img_dir_1="../images/img/feacture/";
		
		
		$img_1 = explode('.', $_FILES['img_icon']['name']);	
		$img_type_1=$img_1[1];//image type(like jpg.png,gif,bmp)
		$extension_type_1 = strtolower($img_type_1);

		if(in_array($extension_type_1 , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type_1=='jpg' || $extension_type_1=='jpeg' || $extension_type_1=='gif' || $extension_type_1=='png' || $extension_type_1=='bmp')
			{
				$originalImage_1=$img_dir_1.$filename_1;
				$fileupload_1=move_uploaded_file ($_FILES['img_icon']['tmp_name'],$originalImage_1);
				if($fileupload_1)
				{
					$query_update_img_icon=mysqli_query($con,"update feacture set img_icon='".$filename_1."' where f_id='".$lastinsert_id."'");
				}
			}
		}
		
	}
	if($query_insert_feacture)
	{
		$message_success .= constant('TI_MESSAGE_FEATURE_SUCCESSFULLY');
	}
	else
	{
		$error .= constant('TI_MESSAGE_FEATURE_ERROR');
		
	}
}

?><div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="far fa-sun"></i>
                        <?php echo constant('TI_MAIN_HEADING_FEATURE');?> </h3>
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
				<?php echo constant('TI_SUB_HEADING1_FEATURE');?>	</a></li>
			<li>
            	<a href="#add" data-toggle="tab"><i class="icon-plus"></i>
				<?php echo constant('TI_SUB_HEADING2_FEATURE');?></a></li>
		</ul>
        
	</div>
	<div class="box-content padded">
		<div class="tab-content">
            <div class="tab-pane box active" id="list">
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                	<thead>
                		<tr>
                    		
							<th><div><?php echo constant('TI_TABLE_HEADING_FEATURE_TITLE');?></div></th> 
							<th><div><?php echo constant('TI_TABLE_HEADING_FEATURE_TEXT');?></div></th>
                    		<th><div><?php echo constant('TI_TABLE_HEADING_FEATURE_ICON');?></div></th> <th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
						</tr>
					</thead>
                    <tbody>
							<?php 

								$query=mysqli_query($con,"SELECT * from feacture");
								$i=0;
								while($row=mysqli_fetch_array($query))
								{ 
									$i++;
										
							?>
								<tr>
								
								<td style="max-width:500px"><?php echo $row['title'];?> </td>
								<td><?php echo $row['smalltext'];?></td>
								<td style="max-width:500px"><img src="../images/img/feacture/<?php echo $row['img_icon'];?>"></td>
								
								<td align="center">								

								<?php
								if($row['status']==1)
								{?>														

								<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('feacture-status.php?fid=<?php echo encrypt_string($row['f_id']);?>')" class="btn btn-green btn-small" rel="tooltip"	data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
								<?php }
								else
								{?>														
											
								<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('feacture-status.php?fid=<?php echo encrypt_string($row['f_id']);?>')" 
								class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
								<?php }?>	





								<a data-toggle="modal" href="feacture-edit.php?fid=<?php echo encrypt_string($row['f_id']);?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

								<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('feacture-delete.php?fid=<?php echo encrypt_string($row['f_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
								
								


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
                                <label class="control-label"><?php echo constant('TI_LABEL_FEATURE_ICON');?></label>
                                <div class="controls">
                                    <input type="file" class="" name="img_icon" id="imgInp" placeholder="<?php echo constant('TI_PLACEHOLDER_FEATURE_ICON');?>"/>
                                </div> 
                            </div>
						   <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_FEATURE_TITLE');?> </label>
                                <div class="controls">

								<input type="text" class="validate[required]" name="title" placeholder="<?php echo constant('TI_PLACEHOLDER_FEATURE_TITLE');?>"/>
								
                                </div>
                            </div>	
							
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_FEATURE_TEXT');?></label>
								<div class="controls">
									<div class="box closable-chat-box">
										<div class="box-content">	
											<div class="chat-message-box">
												<textarea  name="smalltext" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_FEATURE_TEXT');?>"></textarea>
												<script>
												CKEDITOR.replace( "smalltext");
												 CKEDITOR.config.allowedContent = true;
												</script>
											</div>		
										</div>
									</div>
								</div>
							</div>		
                            

                            
                        </div>

                           
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_FEATURE_ADD');?></button>
							<input type="hidden" value="Add new Feacture" name="submit">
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
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_FEATURE_POPUP_FEATURE_DELETE');?></div>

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