<?php
include('include/configure.php');
if(!in_array("16.7", $explode_permistion))//100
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
	

		
	$name = isset($_POST['languages_name'])? $_POST['languages_name']: false;		
	$code = isset($_POST['languages_code'])? strtolower($_POST['languages_code']): false;		
	$image = isset($_POST['languages_image'])? $_POST['languages_image']: false;
	$directory = isset($_POST['languages_directory'])? strtolower($_POST['languages_directory']): false;		
	$sort_order = isset($_POST['languages_sort_ordery'])? $_POST['languages_sort_ordery']: false;
	$languages_set_as_default = isset($_POST['languages_set_as_default'])? $_POST['languages_set_as_default']: false;
	
	$query_insert_language = "INSERT INTO languages (name,code,image,directory,sort_order) VALUES('{$name}','{$code}','{$image}','{$directory}','{$sort_order}')";
	$result_student=mysqli_query($con,$query_insert_language);

	$lastinsertid=mysqli_insert_id($con);

	if($languages_set_as_default=="on")
	{
		$query_update_general_setting=mysqli_query($con,"update general_setting set g_language_default_name='".$name."',g_language_default_code='".$code."',g_language_default_id='".$lastinsertid."', g_language_default_directory='".$directory."' where g_id=1");	
	}
	if($result_student)
	{
		$message_success .=constant('TI_MESSAGE_LANGUAGES_SUCCESSFULLY');
	}
	else
	{
		$error .= constant('TI_MESSAGE_LANGUAGES_ERROR');
	}
	
}
$query_general_setting_languages=mysqli_fetch_array(mysqli_query($con,"select g_language_default_name,g_language_default_code,g_language_default_id from general_setting where g_id=1"));	
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title">
					<i class="icon-language"></i>
					<?php echo constant('TI_MAIN_HEADING_LANGUAGES');?>
					</h3>
				</div>
			</div>
		</div>
	</div> 
	<div class="container-fluid padded">
		<div class="box">
			<?php include("message.php");?>
			<div class="box-header">
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active"><a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_LANGUAGES');?></a></li>
					<li><a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_LANGUAGES');?></a></li>
				</ul>
			</div>
			<div class="box-content padded">
				<div class="tab-content">           
					<div class="tab-pane box active" id="list">
						<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
                			<thead>
                				<tr>							
									<th><div><?php echo constant('TI_TABLE_HEADING_LANGUAGES_NAME'); ?></div></th> 
									<th><div><?php echo constant('TI_TABLE_HEADING_LANGUAGES_CODE'); ?></div></th>
									<th><div><?php echo constant('TI_TABLE_HEADING_LANGUAGES_SET_AS_DEFAULT');?> </div> </th>				
									<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
								</tr>
							</thead>
							<tbody>
							<?php 
								$query=mysqli_query($con,"select * from languages");							
								while($row=mysqli_fetch_array($query))
								{ 													
							?>
								<tr>								
								<td><?php echo $row['name'];?></td>
								<td><?php echo $row['code'];?> </td>

								<td>
									<?php if($query_general_setting_languages['g_language_default_name']==$row['name'] && $query_general_setting_languages['g_language_default_code']==$row['code'] && $query_general_setting_languages['g_language_default_id']==$row['languages_id'])
									{
										echo constant('TI_TABLE_HEADING_LANGUAGES_ANS_SET_AS_DEFAULT');
									}
									else
									{
									?>	
									
										<a data-toggle="modal" href="#modal-setlanguage" onclick="modal_setlanguage('language-set.php?lid=<?php echo encrypt_string($row['languages_id']);?>')" class="btn btn-black btn-small"><?php echo constant('TI_BUTTON_SET_LANGUAGE');?></a>

								<?php } ?>							
								</td>
								
								
							
								<td align="center">
								<a data-toggle="modal" href="languages-edit.php?lid=<?php echo encrypt_string($row['languages_id']);?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

								<?php
									if($query_general_setting_languages['g_language_default_name']==$row['name'] && $query_general_setting_languages['g_language_default_code']==$row['code'] && $query_general_setting_languages['g_language_default_id']==$row['languages_id'])
									{
									}
									else
									{?>
										<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('languages-delete.php?lid=<?php echo encrypt_string($row['languages_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
									<?php }	?>

								

							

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
                                <label class="control-label"><?php echo constant('TI_LABEL_LANGUAGES_NAME');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="languages_name" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_NAME');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_LANGUAGES_CODE');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="languages_code" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_CODE');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_LANGUAGES_IMAGE');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="languages_image" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_IMAGE');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_LANGUAGES_DIRECTORY');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="languages_directory" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_DIRECTORY');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_LANGUAGES_SORT_ORDERY');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="languages_sort_ordery" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_SORT_ORDERY');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_LANGUAGES_SET_AS_DEFAULT');?></label>
                                <div class="controls">
                                    <input type="checkbox" name="languages_set_as_default" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_SET_AS_DEFAULT');?>"/>
                                </div>
                            </div>
                      
							
						</div>			
						
						
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_LANGUAGES_ADD_LANGUAGES');?></button>
							<input type="hidden" value="Add new language" name="submit">

							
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
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CLOSE');?></button>
    </div>
</div>

<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_LANGUAGES_DELETE');?></div>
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


<div id="modal-setlanguage" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i>&nbsp; <?php echo constant('TI_HEADING_POPUP_CONFIRMATION');?></h6>
	</div>
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POPUP_LANGUAGES_SET_DEFAULT');?></div>
    <div class="modal-footer">
    	<a href="" id="change_language_link" class="btn btn-red" ><?php echo constant('TI_BUTTON_CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_BUTTON_CANCEL');?></button>
    </div>
</div>



<script>
function modal_setlanguage(param1)
{
	document.getElementById('change_language_link').href = param1;
}
function modal_delete(param1)
{
	document.getElementById('delete_link').href = param1;
}

function modal_view_student_profile(param1 ,param2 ,param3)
{
	document.getElementById('modal-body-question').innerHTML = 
		'<iframe id="frame1" src="viewstudent.php?s_id='+param2+'" width="100%" height="400" frameborder="0"></iframe>';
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