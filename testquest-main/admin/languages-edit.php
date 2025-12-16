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
if(isset($_POST['languages_id']))
{	
	$name = isset($_POST['languages_name'])? $_POST['languages_name']: false;	
	$code = isset($_POST['languages_code'])? $_POST['languages_code']: false;	
	$image = isset($_POST['languages_image'])? $_POST['languages_image']: false;
	$directory = isset($_POST['languages_directory'])? strtolower($_POST['languages_directory']): false;
	$sort_order = isset($_POST['languages_sort_ordery'])? $_POST['languages_sort_ordery']: false;
	
	$query_update_language=mysqli_query($con,"update languages set name='".$name."',code='".$code."',image='".$image."',directory='".$directory."',sort_order='".$sort_order."' where languages_id='".decrypt_string($_POST['languages_id'])."'");	

	$languages_set_as_default = isset($_POST['languages_set_as_default'])? $_POST['languages_set_as_default']: false;	
	if($languages_set_as_default=="on")
	{
		$query_update_general_setting=mysqli_query($con,"update general_setting set g_language_default_name='".$name."',g_language_default_code='".$code."',g_language_default_id='".decrypt_string($_POST['languages_id'])."',g_language_default_directory='".$directory."' where g_id=1");

		$query_general_language=mysqli_fetch_array(mysqli_query($con,"select g_language_default_id, g_language_default_code, g_language_default_name, g_language_default_directory from general_setting where g_id=1"));

		$_SESSION['admin_languages_id'] = $query_general_language['g_language_default_id'];
		$_SESSION['admin_languages_code'] = $query_general_language['g_language_default_code'];
		$_SESSION['admin_languages_name'] = $query_general_language['g_language_default_name'];
		$_SESSION['admin_languages_directory'] = $query_general_language['g_language_default_directory'];
	}
	if($query_update_language)
	{
		$message_success .=constant('TI_MESSAGE_LANGUAGES_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .= constant('TI_MESSAGE_LANGUAGES_EDIT_ERROR');
	}
	
}
if($_GET['lid']!="")
{
	$languages_id=decrypt_string($_GET['lid']);
	$query_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM languages where languages_id='".$languages_id."'"));
	

	$query_general_setting_languages=mysqli_fetch_array(mysqli_query($con,"select g_language_default_name,g_language_default_code,g_language_default_id from general_setting where g_id=1"));
}

?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-language"></i>
					<?php echo constant('TI_MAIN_HEADING_LANGUAGES');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_LANGUAGES');?></a>
					</li>
				</ul>	
			</div>
			<div class="box-content padded">
				<div class="tab-content">        
					<?php include("message.php");?>
					<div class="tab-pane active" id="add" style="padding: 5px">
						<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">					
						
                        <div class="padded">                 
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_LANGUAGES_NAME');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="languages_name" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_NAME');?>" value="<?php echo $query_result['name'];?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_LANGUAGES_CODE');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="languages_code" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_CODE');?>" value="<?php echo $query_result['code'];?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_LANGUAGES_IMAGE');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="languages_image" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_IMAGE');?>" value="<?php echo $query_result['image'];?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_LANGUAGES_DIRECTORY');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="languages_directory" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_DIRECTORY');?>" value="<?php echo $query_result['directory'];?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_LANGUAGES_SORT_ORDERY');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="languages_sort_ordery" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_SORT_ORDERY');?>" value="<?php echo $query_result['sort_order'];?>"/>
                                </div>
                            </div>
							<?php if($query_general_setting_languages['g_language_default_name']!=$query_result['name'] && $query_general_setting_languages['g_language_default_code']!=$query_result['code'] && $query_general_setting_languages['g_language_default_id']!=$query_result['languages_id'])
							{?>

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_LANGUAGES_SET_AS_DEFAULT');?></label>
                                <div class="controls">
                                    <input type="checkbox" name="languages_set_as_default" placeholder="<?php echo constant('TI_PLACEHOLDER_LANGUAGES_SET_AS_DEFAULT');?>"/>
                                </div>
                            </div>
							<?php } ?>
                      
							
						</div>		
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_LANGUAGES_EDIT_LANGUAGES');?></button>
							<input type="hidden" name="languages_id" value="<?php echo $_GET['lid'];?>">

							<a href="languages.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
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