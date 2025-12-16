<?php
include('include/configure.php');
if(!in_array("15.5.1", $explode_permistion))//100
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
	$cat_title = isset($_POST['cat_title'])? $_POST['cat_title']: false;
	$status=1;
	$stmt = $con->prepare("INSERT INTO blog_categories (cat_title, status) VALUES (?, ?)");	
	$stmt->bind_param("si", $cat_title, $status);
	if($stmt->execute())
	{
		$message_success .= constant('TI_MESSAGE_POST_CATEGORY_SUCCESSFULLY');
		$stmt->close();
	}
	else
	{
		$error .=  constant('TI_MESSAGE_POST_CATEGORY_ERROR');
	}



}


?>
	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">                        
						<i class="fab fa-usps"></i>
                        <?php echo constant('TI_MAIN_HEADING_POST_CATEGORY');?> </h3>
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
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_POST_CATEGORY');?></a>
							</li>
							<li>
								<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_POST_CATEGORY');?></a>
							</li>
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>										
											<th><div><?php echo constant('TI_TABLE_HEADING_POST_CATEGORY_CATEGORY_NAME');?></div></th>   
											 
											<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
										</tr>
									</thead>
									<tbody>
										<?php 

											$query=mysqli_query($con,"SELECT * from blog_categories");	while($row=mysqli_fetch_array($query))
											{																
											?>
											<tr>
												
												<td><?php echo $row['cat_title'];?></td>
												
												<td align="center">
													<?php
														if($row['status']==1)
														{?>														

				<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('blog-category-status.php?bcid=<?php echo encrypt_string($row['cat_id']);?>')" class="btn btn-green btn-small" rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
													<?php }
														else
														{?>
			<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('blog-category-status.php?bcid=<?php echo encrypt_string($row['cat_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
													<?php }?>
													<a data-toggle="modal" href="blog-category-edit.php?bcid=<?php echo encrypt_string($row['cat_id']); ?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

													<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('blog-category-delete.php?bcid=<?php echo encrypt_string($row['cat_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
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
													<label class="control-label"><?php echo constant('TI_LABEL_POST_CATEGORY_NAME_CATEGORY_NAME');?></label>
													<div class="controls">

														<input type="text" class="validate[required]" name="cat_title" placeholder="<?php echo constant('TI_PLACEHOLDER_POST_CATEGORY_CATEGORYNAME');?>"/>

													

													</div>
												</div>
											</div>
											<div class="form-actions">
												<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_POST_CATEGORY_ADD_CATEGORY');?></button>
												<input type="hidden" value="Add new Category" name="submit">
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
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POST_POPUP_CATEGORY_DELETE');?></div>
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