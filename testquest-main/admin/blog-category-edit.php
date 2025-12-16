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
if(isset($_POST['submit']) && $_POST['cat_id']!="")
{
	$cat_id=decrypt_string($_POST['cat_id']);
	$cat_title = isset($_POST['cat_title'])? htmlspecialchars($_POST['cat_title']): false;
	
	$stmt = $con->prepare("UPDATE blog_categories SET cat_title=? where cat_id=? ");
	$stmt->bind_param("si",$cat_title,$cat_id); 
	if($stmt->execute())
	{			
		$message_success .= constant('TI_MESSAGE_POST_CATEGORY_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_POST_CATEGORY_EDIT_ERROR');
	}
}
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="fab fa-usps"></i><?php echo constant('TI_MAIN_HEADING_POST_CATEGORY');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_POST_CATEGORY');?></a>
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
									<label class="control-label"><?php echo constant('TI_LABEL_POST_CATEGORY_NAME_CATEGORY_NAME');?></label>
									<div class="controls">
									<?php
									if($_GET['bcid']!="")
									{
										$cat_id=decrypt_string($_GET['bcid']);
										$query_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM blog_categories where cat_id='".$cat_id."'"));

									}?>

									<input type="text" class="validate[required]" name="cat_title" placeholder="<?php echo constant('TI_PLACEHOLDER_POST_CATEGORY_CATEGORYNAME');?>" value="<?php echo $query_result['cat_title'];?>"/>
									</div>
								</div>						
							</div>
							<div class="form-actions">
								<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_POST_CATEGORY_EDIT_CATEGORY');?></button>
								<input type="hidden" value="Edit_category" name="submit">
								<input type="hidden" value="<?php echo $_GET['bcid'];?>" name="cat_id">
								<a href="blog-category.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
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