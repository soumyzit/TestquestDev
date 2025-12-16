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
if(isset($_POST['submit']) && $_POST['post_id']!="")
{
	$post_id=decrypt_string($_POST['post_id']);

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
		$query_update=mysqli_query($con,"update posts set post_image='".$post_image."' where post_id='".$post_id."'");
	}
	
	
	$stmt = $con->prepare("UPDATE posts SET post_title=?, post_category_id=?, post_status=?, post_tags=?, post_content=? where post_id=? ");
	$stmt->bind_param("sssssi",$post_title,$post_category_id,$post_status,$post_tags,$post_content,$post_id); 
	if($stmt->execute())
	{			
		$message_success .= constant('TI_MESSAGE_POST_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_POST_EDIT_ERROR');
	}
}

if($_GET['bid']!="")
{
	$post_id=decrypt_string($_GET['bid']);
	$query_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM posts where post_id='".$post_id."'"));
}
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"> <i class="fab fa-blogger"></i><?php echo constant('TI_MAIN_HEADING_POST');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_POST');?></a>
					</li>
				</ul>	
			</div>
			<div class="box-content padded">
				<div class="tab-content">        
					<?php include("message.php");?>
					<div class="tab-pane active" id="add" style="padding: 5px">
						<form method="post" action="<?php $PHP_SELF ?>" class="form-horizontal validatable" enctype="multipart/form-data">
							<div class="padded">                   
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_POST_TITLE');?></label>
									<div class="controls">
										<input type="text" class="validate[required]" name="title" placeholder="<?php echo constant('TI_PLACEHOLDER_POST_TITLE');?>" value="<?php echo stripslashes($query_result['post_title']);?>">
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
												?>
												<option value="<?php echo $cat_id;?>" <?php if($cat_id==$query_result['post_category_id']){echo 'selected';}?>><?php echo $cat_title;?></option>

												<?php
											}
											?>
										</select>
									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_POST_STATUS');?></label>
									<div class="controls">
										<select name="post_status" class="form-control" id="">
										<option value="Draft" <?php if('Draft'==$query_result['post_status']){echo 'selected';}?>><?php echo constant('TI_OPTION_POST_STATUS_DRAFT')?></option>
										<option value="Publish" <?php if('Publish'==$query_result['post_status']){echo 'selected';}?>><?php echo constant('TI_OPTION_POST_STATUS_PUBLISH');?></option>
										</select>
									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_POST_IMAGE');?></label>
									<div class="controls">
										<input type="file" name="post_image">
									</div>
								</div>
								<?php if($query_result['post_image']){?>
								<div class="control-group">
									<label class="control-label"></label>
									<div class="controls">
									<img src="../images/blog/<?php echo $query_result['post_image'];?>">	
									</div>
								</div>
								<?php } ?>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_POST_TAG');?></label>
									<div class="controls">
										 <input type="text" class="form-control" name="post_tags" value="<?php echo $query_result['post_tags'];?>"  placeholder="<?php echo constant('TI_PLACEHOLDER_POST_TAG');?>">
									</div>
								</div>
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_POST_CONTENT');?></label>
									<div class="controls">	
										<div class="box closable-chat-box">
											<div class="box-content">
												<div class="chat-message-box">
													<textarea name="post_content" id="post_content" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_POST_CONTENT')?>"><?php echo $query_result['post_content'];?></textarea>
												</div>
											</div>
										</div>

									</div>
								</div>
								
							</div>
							<div class="form-actions">
								<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_POST_EDIT_POST');?></button>
								<input type="hidden" value="Edit_posts" name="submit">
								<input type="hidden" value="<?php echo $_GET['bid'];?>" name="post_id">
								<a href="blog.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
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
</html>