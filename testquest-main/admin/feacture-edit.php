<?php
include('include/configure.php');
if(!in_array("15.2.2", $explode_permistion))//100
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
if(isset($_POST['submit'])&& $_POST['f_id']!="")
{	
	$f_id = isset($_POST['f_id'])? decrypt_string($_POST['f_id']): false;
	$title = isset($_POST['title'])? $_POST['title']: false;	
	$smalltext = isset($_POST['smalltext'])? $_POST['smalltext']: false;
	$query_update = mysqli_query($con,"update feacture set title='".$title."', smalltext='".$smalltext."' where f_id='".$f_id."'"); 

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
					$query_update_img_icon=mysqli_query($con,"update feacture set img_icon='".$filename_1."' where f_id='".$f_id."'");
				}
			}
		}
		
	}
	
	if($query_update)
	{
		$message_success .=constant('TI_MESSAGE_FEATURE_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .= constant('TI_MESSAGE_FEATURE_EDIT_ERROR');
	}
	
}
if($_GET['fid']!="")
{
	$f_id=decrypt_string($_GET['fid']);
	$QueryResult=mysqli_fetch_array(mysqli_query($con,"select * from feacture where f_id='".$f_id."'"));
}

?>

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="far fa-sun"></i> <?php echo constant('TI_MAIN_HEADING_FEATURE');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_FEATURE');?></a>
					</li>
				</ul>	
			</div>
			<div class="box-content padded">
				<div class="tab-content">        
					<?php include("message.php");?>
					<div class="tab-pane active" id="add" style="padding: 5px">
						
					<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" enctype="multipart/form-data">
			             
			        <div class="padded"> 
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_FEATURE_ICON');?></label>
                                <div class="controls">
                                    <input type="file" class="" name="img_icon" id="imgInp" placeholder="<?php echo constant('TI_PLACEHOLDER_FEATURE_ICON');?>"/>
                                </div> 
                            </div>
							<?php if($QueryResult['img_icon']!=""){?>
							<div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">
                                    <img src="../images/img/feacture/<?php echo $QueryResult['img_icon'];?>">
                                </div> 
                            </div>

							<?php } ?>

						   <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_FEATURE_TITLE');?> </label>
                                <div class="controls">

								<input type="text" class="validate[required]" name="title" placeholder="<?php echo constant('TI_PLACEHOLDER_FEATURE_TITLE');?>" value="<?php echo $QueryResult['title'];?>"/>
								
                                </div>
                            </div>	
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_FEATURE_TEXT');?></label>
								<div class="controls">
									<div class="box closable-chat-box">
										<div class="box-content">	
											<div class="chat-message-box">
												<textarea  name="smalltext" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_FEATURE_TEXT');?>"><?php echo $QueryResult['smalltext'];?></textarea>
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
							<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_FEATURE_EDIT');?></button>
							<a href="feacture.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
							<input type="hidden" value="Add Feature" name="submit">
							<input type="hidden" value="<?php echo encrypt_string($QueryResult['f_id']);?>" name="f_id">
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