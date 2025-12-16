<?php
include('include/configure.php');
if(!in_array("15.5.2", $explode_permistion))//100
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
	$post_title = isset($_POST['title'])? mysqli_real_escape_string($con,$_POST['title']): false;
	$post_category_id = isset($_POST['post_category_id'])? $_POST['post_category_id']: false;
	$post_author = isset($_SESSION['admin_name'])? $_SESSION['admin_name']: false;
	$post_status = isset($_POST['post_status'])? $_POST['post_status']: false;
	$post_tags = isset($_POST['post_tags'])? $_POST['post_tags']: false;
	$post_content = isset($_POST['post_content'])? $_POST['post_content']: false;


	if(!empty($_FILES['post_image']['name']))
	{
		$post_image = $_FILES['post_image']['name'];
		$tmp_post_image = $_FILES['post_image']['tmp_name'];
		move_uploaded_file($tmp_post_image, "../images/blog/$post_image");
	}
	else
	{
		$post_image="";
	}

	$query = "INSERT INTO posts(post_category_id, post_title, post_author, post_status, post_tags, post_content, post_date, post_image, post_video,post_comment_count,post_views) VALUES ('".$post_category_id."','".$post_title."','".$post_author."','".$post_status."','".$post_tags."','".$post_content."',now(),'".$post_image."', '','0' ,'0')";
	$query_post = mysqli_query($con,$query);
	
	if($query_post)
	{
		$message_success .=constant('TI_MESSAGE_POST_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_POST_ERROR');
	}
}


?>
	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                       <i class="fab fa-blogger"></i>
                        <?php echo constant('TI_MAIN_HEADING_POST');?> </h3>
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
								<a href="#list" data-toggle="tab"><i class="icon-align-justify"></i><?php echo constant('TI_SUB_HEADING1_POST');?></a>
							</li>
							<li>
								<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING2_POST');?></a>
							</li>
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<table cellpadding="0" cellspacing="0" border="0" class="dTable responsive">
									<thead>
										<tr>
											<th><div><?php echo constant('TI_TABLE_HEADING_POST_AUTHOR');?></div></th> 
											<th><div><?php echo constant('TI_TABLE_HEADING_POST_TITLE');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_POST_CATEGORY');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_POST_IMAGE');?></div></th>
											
											<th><div><?php echo constant('TI_TABLE_HEADING_POST_VIEWS');?></div></th>
											<th><div><?php echo constant('TI_TABLE_HEADING_POST_DATE');?></div></th>
											<!-- <th><div><?php echo constant('TI_TABLE_HEADING_POST_CONTENT');?></div></th> -->	
											<th><div><?php echo constant('TI_TABLE_HEADING_OPTIONS');?></div></th>
										</tr>
									</thead>
									<tbody>
										<?php 

											$query=mysqli_query($con,"SELECT * from posts");
											while($row=mysqli_fetch_array($query))
											{
												$query_categoriy =mysqli_fetch_array(mysqli_query($con,"SELECT * FROM blog_categories WHERE cat_id = '".$row['post_category_id']."'"));

												$query_comments =mysqli_query($con,"SELECT * FROM comments WHERE comment_post_id = '".$row['post_id']."'");
												$comments_count=mysqli_num_rows($query_comments);
                        
												
											?>
											<tr>												
												<td><?php echo $row['post_author'];?></td>
												<td><?php echo stripslashes($row['post_title']);?></td>
												<td><?php echo $query_categoriy['cat_title'];?></td>
												<td><?php if(!empty($row['post_image'])){?>
												<img src="../images/blog/<?php echo $row['post_image'];?>" style="height:80px">
												<?php } ?>
												</td>												
												<td><?php echo $row['post_views'];?></td>
												<td><?php echo date_convert_fech($row['post_date']);?></td>
												<!-- <td><?php echo substr($row['post_content'],0,150);?></td> -->
												
												<td align="center">
												<?php
												if($row['post_status']=='Publish')
												{?>	
												<a data-toggle="modal" href="#modal-status-deactive" onclick="modal_status_deactive('blog-status.php?bid=<?php echo encrypt_string($row['post_id']);?>')" class="btn btn-green btn-small" rel="tooltip" data-original-title="<?php echo constant('TI_BUTTON_ACTIVATE');?>"><i class="fas fa-lock-open"></i></a>
												<?php }
												else
												{?>														
															
												<a data-toggle="modal" href="#modal-status-active" onclick="modal_status_active('blog-status.php?bid=<?php echo encrypt_string($row['post_id']);?>')" class="btn btn-gold btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DEACTIVATE');?>"><i class="fas fa-lock"></i></a>
												<?php }?>	
													
												<a data-toggle="modal" href="blog-edit.php?bid=<?php echo encrypt_string($row['post_id']); ?>" class="btn btn-gray btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_EDIT');?>"><i class="fas fa-pencil-alt"></i></a>

												<a data-toggle="modal" href="#modal-delete" onclick="modal_delete('blog-delete.php?bid=<?php echo encrypt_string($row['post_id']);?>')" class="btn btn-red btn-small" rel="tooltip"  data-original-title="<?php echo constant('TI_BUTTON_DELETE');?>"><i class="fas fa-trash-alt"></i></a>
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
													<label class="control-label"><?php echo constant('TI_LABEL_POST_TITLE');?></label>
													<div class="controls">
														<input type="text" class="validate[required]" name="title" placeholder="<?php echo constant('TI_PLACEHOLDER_POST_TITLE');?>">
													</div>
												</div>
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_POST_CATEGORY');?></label>
													<div class="controls">
														<select class="form-control" name="post_category_id" id="">
															<?php
															$query = "SELECT * FROM blog_categories";
															$get_categories = mysqli_query($con, $query);								
															while($row = mysqli_fetch_assoc($get_categories)){
																$cat_title = $row['cat_title'];
																$cat_id = $row['cat_id'];
																echo "<option value='$cat_id'>{$cat_title}</option>";
															}
															?>
														</select>
													</div>
												</div>
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_POST_STATUS');?></label>
													<div class="controls">
														<select name="post_status" class="form-control" id="">
														<option value="Draft"><?php echo constant('TI_OPTION_POST_STATUS_DRAFT')?></option>
														<option value="Publish"><?php echo constant('TI_OPTION_POST_STATUS_PUBLISH');?></option>
														</select>
													</div>
												</div>
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_POST_IMAGE');?></label>
													<div class="controls">
														<input type="file" name="post_image">
													</div>
												</div>
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_POST_TAG');?></label>
													<div class="controls">
														 <input type="text" class="form-control" name="post_tags" placeholder="<?php echo constant('TI_PLACEHOLDER_POST_TAG');?>">
													</div>
												</div>
												<div class="control-group">
													<label class="control-label"><?php echo constant('TI_LABEL_POST_CONTENT');?></label>
													<div class="controls">	
														<div class="box closable-chat-box">
															<div class="box-content">
																<div class="chat-message-box">
																	<textarea name="post_content" id="post_content" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_POST_CONTENT')?>"></textarea>
																</div>
															</div>
														</div>

													</div>
												</div>
												
											</div>
											<div class="form-actions">
												<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_POST_ADD_PUBLISH_POST');?></button>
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
   <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_MESSAGE_POST_POPUP_DELETE');?></div>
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