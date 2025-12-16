<?php
include('include/configure.php');
if(!in_array("2", $explode_permistion))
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
if(isset($_POST['submit']) && $_POST['categories_id']!="")
{
	$categories_id=decrypt_string($_POST['categories_id']);
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
	{
		$query_update_categories = mysqli_query($con,"UPDATE catigories_description SET categories_name='".$_POST['category_name'][$languages[$i]['id']]."' where categories_id='".$categories_id."' and languages_id='".$languages[$i]['id']."'");   

    }
	if($query_update_categories)
	{			
		$message_success .= constant('TI_MESSAGE_CATEGORY_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_CATEGORY_ERROR');
	}
}
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-linode"></i><?php echo constant('TI_MAIN_HEADING_CATEGORY');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_CATEGORY');?></a>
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
									<label class="control-label"><?php echo constant('TI_LABEL_CATEGORY_NAME_CATEGORY_NAME');?></label>
									<div class="controls">
									<?php
									for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
									{

										if($_GET['cid']!="")
										{
											$categories_id=decrypt_string($_GET['cid']);
											$query_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM catigories_description where categories_id='".$categories_id."' and languages_id='".$languages[$i]['id']."'"));

										}


									?>
									<input type="text" class="validate[required]" name="category_name[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_CATEGORY_CATEGORYNAME');?>" value="<?php echo $query_result['categories_name'];?>"/>&nbsp;&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>

									<?php														 
									}
									?>

									</div>
								</div>						
							</div>
							<div class="form-actions">
								<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_CATEGORY_EDIT_CATEGORY');?></button>
								<input type="hidden" value="Edit_category" name="submit">
								<input type="hidden" value="<?php echo $_GET['cid'];?>" name="categories_id">
								<a href="categories.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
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