<?php
include('include/configure.php');
if(!in_array("15.2.8", $explode_permistion))//100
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

	$URL = isset($_POST['URL'])? $_POST['URL']: false;

	$query_insert_ec = mysqli_query($con,"INSERT INTO exam_covered (URL,exam_covered_status,img_1,img_2) VALUES('".$URL."','1','','')");
	$lastinsert_id=mysqli_insert_id($con);


	if($_FILES['img_1']['name']!="")
	{	
		//$current_date_1=date("Y-m-d");
		$current_time_1=date("Y_m_d_h_i_s");
		$filename_1 = $current_time_1.'_'.$_FILES['img_1']['name'];
		$img_dir_1="../images/img/exam_corved/";	
		
		$img_1 = explode('.', $_FILES['img_1']['name']);	
		$img_type_1=$img_1[1];//image type(like jpg.png,gif,bmp)
		$extension_type_1 = strtolower($img_type_1);

		if(in_array($extension_type_1 , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type_1=='jpg' || $extension_type_1=='jpeg' || $extension_type_1=='gif' || $extension_type_1=='png' || $extension_type_1=='bmp')
			{
				$originalImage_1=$img_dir_1.$filename_1;
				$fileupload_1=move_uploaded_file ($_FILES['img_1']['tmp_name'],$originalImage_1);
				if($fileupload_1)
				{
					$query_update_img_icon=mysqli_query($con,"update exam_covered set img_1='".$filename_1."' where ec_id='".$lastinsert_id."'");
				}
			}
		}
		
	}
	if($_FILES['img_2']['name']!="")
	{	
		//$current_date_1=date("Y-m-d");
		$current_time_2=date("Y_m_d_h_i_s");
		$filename_2 = $current_time_2.'_'.$_FILES['img_2']['name'];
		$img_dir_2="../images/img/exam_corved/";	
		
		$img_2 = explode('.', $_FILES['img_2']['name']);	
		$img_type_2=$img_2[1];//image type(like jpg.png,gif,bmp)
		$extension_type_2 = strtolower($img_type_2);

		if(in_array($extension_type_2 , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type_2=='jpg' || $extension_type_2=='jpeg' || $extension_type_2=='gif' || $extension_type_2=='png' || $extension_type_2=='bmp')
			{
				$originalImage_2=$img_dir_2.$filename_2;
				$fileupload_2=move_uploaded_file ($_FILES['img_2']['tmp_name'],$originalImage_2);
				if($fileupload_2)
				{
					$query_update_img_icon=mysqli_query($con,"update exam_covered set img_2='".$filename_2."' where ec_id='".$lastinsert_id."'");
				}
			}
		}
		
	}
	if($query_insert_ec)
	{
		$message_success .= constant('TI_MESSAGE_EXAMCOVERED_SUCCESSFULLY');
	}
	else
	{
		$error .= constant('TI_MESSAGE_EXAMCOVERED_ERROR');
		
	}
}

?><div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-atom"></i>
                        <?php echo constant('TI_MAIN_HEADING_EXAMCOVERED');?> </h3>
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
				<?php echo constant('TI_SUB_HEADING1_EXAMCOVERED');?>	</a></li>
			<li><a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_EXAMCOVERED');?></a></li>
		</ul>
        
	</div>
	<div class="box-content padded">
		<div class="tab-content">
            <div class="tab-pane box active" id="list">
                <table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                	<thead>
                		<tr>
                    		
							<th><div><?php echo constant('TI_TABLE_HEADING_EXAMCOVERED_IMAGE');?></div></th> 
							<th><div><?php echo constant('TI_TABLE_HEADING_EXAMCOVERED_URL');?></div></th> 		  
							
                    		<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
						</tr>
					</thead>
                    <tbody>
							<?php 

								$query=mysqli_query($con,"SELECT * from exam_covered");
								$i=0;
								while($row=mysqli_fetch_array($query))
								{ 
									$i++;
										
							?>
								<tr>
								<td style="max-width:500px;background:#e81d51">
								<?php if(!empty( $row['img_1'])){?>
								<img src="../images/img/exam_corved/<?php echo $row['img_1'];?>">
								<?php } ?>
								</td>
								<td style="max-width:500px"><?php echo $row['URL'];?> </td>
								
								<td align="center">
								<?php
								if($row['exam_covered_status']==1)
								{?>														

								<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('exam-covered-status.php?ecid=<?php echo encrypt_string($row['ec_id']);?>')" class="btn btn-green btn-small" rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
								<?php }
								else
								{?>														
								<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('exam-covered-status.php?ecid=<?php echo encrypt_string($row['ec_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
									<?php }?>	
								<a data-toggle="modal" href="exam-covered-edit.php?ecid=<?php echo encrypt_string($row['ec_id']);?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>
								<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('exam-covered-delete.php?ecid=<?php echo encrypt_string($row['ec_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
								
								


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
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAMCOVERED_IMAGE');?></label>
                                <div class="controls">
                                    <input type="file" class="" name="img_1" id="img_1" />
                                </div> 
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAMCOVERED_IMAGEHOVER');?></label>
                                <div class="controls">
                                    <input type="file" class="" name="img_2" id="img_2" />
                                </div> 
                            </div>
						   <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAMCOVERED_URL');?> </label>
                                <div class="controls">

								<input type="text" class="validate[required]" name="URL" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAMCOVERED_URL');?>"/>
								
                                </div>
                            </div>						                   
                            

                           
                        </div>

                           
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_EXAMCOVERED_ADD');?></button>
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
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_EXAMCOVERED_POPUP_EXAMCOVERED_DELETE');?></div>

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