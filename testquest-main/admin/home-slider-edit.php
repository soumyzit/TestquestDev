<?php
include('include/configure.php');
if(!in_array("15.2.1", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';

if (isset($_POST['submit']) and isset($_POST['slider_id'])) 
{ 
	
	$slider_id = isset($_POST['slider_id'])? decrypt_string($_POST['slider_id']): '0';


	$slider_image_position = isset($_POST['slider_image_position'])? $_POST['slider_image_position']: '0';	
	$slider_title = isset($_POST['slider_title'])? $_POST['slider_title']: false;		
	$slider_description = isset($_POST['slider_description'])? $_POST['slider_description']: false;
	$slider_button_status = isset($_POST['slider_button_status'])? $_POST['slider_button_status']: '0';
	if($slider_button_status==1)
	{
		$slider_button_name_1 = isset($_POST['slider_button_name_1'])? $_POST['slider_button_name_1']: false;
		$slider_button_link_1 = isset($_POST['slider_button_link_1'])? $_POST['slider_button_link_1']: false;
		$slider_button_name_2 = isset($_POST['slider_button_name_2'])? $_POST['slider_button_name_2']: false;
		$slider_button_link_2 = isset($_POST['slider_button_link_2'])? $_POST['slider_button_link_2']: false;
	}
	else
	{
		$slider_button_name_1 = '';
		$slider_button_link_1 = '';
		$slider_button_name_2 = '';
		$slider_button_link_2 = '';
	}

	$query_update_image_slider = mysqli_query($con,"update image_slider set  slider_title='".$slider_title."', slider_description='".$slider_description."', slider_image_position='".$slider_image_position."', slider_button_status='".$slider_button_status."', slider_button_link_1='".$slider_button_link_1."', slider_button_name_1='".$slider_button_name_1."', slider_button_link_2='".$slider_button_link_2."', slider_button_name_2='".$slider_button_name_2."' where slider_id='".$slider_id."'");


	if($_FILES['slider_background_image']['name']!="")
	{	
		//$current_date_1=date("Y-m-d");
		$current_time_1=date("Y_m_d_h_i_s");
		$filename_1 = $current_time_1.'_'.$_FILES['slider_background_image']['name'];
		$img_dir_1="../images/img/slider/";
		
		
		$img_1 = explode('.', $_FILES['slider_background_image']['name']);	
		$img_type_1=$img_1[1];//image type(like jpg.png,gif,bmp)
		$extension_type_1 = strtolower($img_type_1);

		if(in_array($extension_type_1 , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type_1=='jpg' || $extension_type_1=='jpeg' || $extension_type_1=='gif' || $extension_type_1=='png' || $extension_type_1=='bmp')
			{
				$originalImage_1=$img_dir_1.$filename_1;
				$fileupload_1=move_uploaded_file ($_FILES['slider_background_image']['tmp_name'],$originalImage_1);
				if($fileupload_1)
				{
					$query_update_slider_background_image=mysqli_query($con,"update image_slider set slider_background_image='".$filename_1."' where slider_id='".$slider_id."'");
				}
			}
		}		
	}
	if($_FILES['slider_image']['name']!="")
	{	
		//$current_date_1=date("Y-m-d");
		$current_time_1=date("Y_m_d_h_i_s");
		$filename_2 = $current_time_1.'_'.$_FILES['slider_image']['name'];
		$img_dir_1="../images/img/slider/";
		
		
		$img_1 = explode('.', $_FILES['slider_image']['name']);	
		$img_type_1=$img_1[1];//image type(like jpg.png,gif,bmp)
		$extension_type_1 = strtolower($img_type_1);

		if(in_array($extension_type_1 , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type_1=='jpg' || $extension_type_1=='jpeg' || $extension_type_1=='gif' || $extension_type_1=='png' || $extension_type_1=='bmp')
			{
				$originalImage_1=$img_dir_1.$filename_2;
				$fileupload_1=move_uploaded_file ($_FILES['slider_image']['tmp_name'],$originalImage_1);
				if($fileupload_1)
				{
					$query_update_img_icon=mysqli_query($con,"update image_slider set slider_image='".$filename_2."' where slider_id='".$slider_id."'");
				}
			}
		}
		
	}


	if($query_update_image_slider)
	{
		$message_success .= constant('TI_MESSAGE_IMAGE_SLIDER_SUCCESSFULLY_EDIT');
	}
	else
	{
		$error .= constant('TI_MESSAGE_IMAGE_SLIDER_EDITERROR');
		
	}
}



if(isset($_GET['sid']))
{
	$slider_id=decrypt_string($_GET['sid']);

	$stmt = $con->prepare('SELECT slider_background_image, slider_image, slider_title, slider_description, slider_image_position, slider_button_status,slider_button_link_1, slider_button_name_1, slider_button_link_2, slider_button_name_2, slider_status FROM image_slider WHERE slider_id = ?');
	$stmt->bind_param('i', $slider_id);
	$stmt->execute(); 
	$stmt->store_result();
	$stmt->bind_result($slider_background_image, $slider_image, $slider_title, $slider_description, $slider_image_position, $slider_button_status,$slider_button_link_1, $slider_button_name_1, $slider_button_link_2, $slider_button_name_2, $slider_status);
	$stmt->fetch();
}

?>
<script type="text/javascript"> 
	<!-- 
	function showMe (it, box) { 
	  var vis = (box.checked) ? "block" : "none"; 
	  document.getElementById(it).style.display = vis;
	} 
	//--> 
</script>

<div class="main-content">
                    <div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="far fa-sun"></i>
                        <?php echo constant('TI_MAIN_HEADING_IMAGE_SLIDER');?> </h3>
                    </div>

                </div>
            </div>
        </div>
        
              <div class="container-fluid padded">
                <div class="box">

				<?php include("message.php");?>

	<div class="box-header">
    
		<ul class="nav nav-tabs nav-tabs-left">
			<li>
          
			<li  class="active">
            	<a href="#add" data-toggle="tab"><i class="icon-plus"></i>
					     <?php echo constant('TI_SUB_HEADING3_IMAGE_SLIDER');?></a></li>
		</ul>
        
	</div>
	<div class="box-content padded">
		<div class="tab-content">
           
                   
			<div class="tab-pane box active" id="add" style="padding: 5px">
                <div class="box-content">
                	<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" enctype="multipart/form-data">
					

						<div class="padded"> 
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_IMAGE_SLIDER_BACKGROUND_IMAGE');?></label>
                                <div class="controls">
                                    <input type="file" class="" name="slider_background_image" id="imgInp" placeholder="<?php echo constant('TI_PLACEHOLDER_IMAGE_SLIDER_BACKGROUND_IMAGE');?>"/>
                                </div> 
                            </div>
							<div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">
                                    <?php if(!empty($slider_background_image))
									{?>
										<img src="../images/img/slider/<?php echo $slider_background_image;?>">
										
									<?php }?>
                                </div> 
                            </div>
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_IMAGE_SLIDER_SLIDER_IMAGE_POSITION');?></label>
								<div class="controls">
									<select name="slider_image_position" onChange="getState(this.value)" class="validate[required]">
									<option value="" ><?php echo constant('TI_DROPDOWN_IMAGE_SLIDER_IMAGE_POSITION');?></option>  	<option value="1" <?php if($slider_image_position==1){echo 'selected="selected"';}?>><?php echo constant("TI_DROPDOWN_IMAGE_SLIDER_IMAGE_OPTION_1");?></option>
										<option value="2" <?php if($slider_image_position==2){echo 'selected="selected"';}?>><?php echo constant("TI_DROPDOWN_IMAGE_SLIDER_IMAGE_OPTION_2");?></option>
										<option value="3" <?php if($slider_image_position==3){echo 'selected="selected"';}?>><?php echo constant("TI_DROPDOWN_IMAGE_SLIDER_IMAGE_OPTION_3");?></option>					
									</select>
								</div>
							</div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_IMAGE_SLIDER_SLIDER_IMAGE');?></label>
                                <div class="controls">
                                    <input type="file" class="" name="slider_image" id="imgInp" placeholder="<?php echo constant('TI_PLACEHOLDER_IMAGE_SLIDER_IMAGE');?>"/>
                                </div> 
                            </div>
							<div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">
                                    <?php if(!empty($slider_image))
									{?>
										<img src="../images/img/slider/<?php echo $slider_image;?>">
										
									<?php }?>
                                </div> 
                            </div>
						   <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_IMAGE_SLIDER_TITLE');?> </label>
                                <div class="controls">

								<input type="text" class="validate[required]" name="slider_title" placeholder="<?php echo constant('TI_PLACEHOLDER_IMAGE_SLIDER_TITLE');?>" value="<?php echo $slider_title;?>"/>
								
                                </div>
                            </div>	
							
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_IMAGE_SLIDER_DESCRIPTION');?></label>
								<div class="controls">
									<div class="box closable-chat-box">
										<div class="box-content">	
											<div class="chat-message-box">
												<textarea  name="slider_description" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_IMAGE_SLIDER_DESCRIPTION');?>"><?php echo $slider_description;?></textarea>
												<script>
												CKEDITOR.replace( "slider_description");
												 CKEDITOR.config.allowedContent = true;
												</script>
											</div>		
										</div>
									</div>
								</div>
							</div>	           
							                 
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_MAGE_SLIDE_BUTTON_STATUS');?></label>
                                <div class="controls">
                                <input type="checkbox" name="slider_button_status"  value="1" onclick="showMe('div1', this)"  <?php if($slider_button_status==1){ echo 'checked="checked"';} ?>/>
								</div>
                            </div>
							<div  id="div1"  <?php if($slider_button_status==1){} else { echo 
							'style="display:none"';}?> >
<div class="control-group">
	<label class="control-label"><?php echo constant('TI_LABEL_IMAGE_SLIDER_BUTTON_NAME_1');?> </label>
	<div class="controls">

	<input type="text" class="validate[required]" name="slider_button_name_1" placeholder="<?php echo constant('TI_PLACEHOLDER_IMAGE_SLIDER_BUTTON_NAME_1');?>" value="<?php echo $slider_button_name_1;?>"/>
	
	</div>
</div>	

<div class="control-group">
	<label class="control-label"><?php echo constant('TI_LABEL_IMAGE_SLIDER_BUTTON_NAME_1_URL');?> </label>
	<div class="controls">

	<input type="text" class="validate[required]" name="slider_button_link_1" placeholder="<?php echo constant('TI_PLACEHOLDER_IMAGE_SLIDER_BUTTON_NAME_1_URL');?>" value="<?php echo $slider_button_link_1;?>"/>
	
	</div>
</div>	

<div class="control-group">
	<label class="control-label"><?php echo constant('TI_LABEL_IMAGE_SLIDER_BUTTON_NAME_2');?> </label>
	<div class="controls">

	<input type="text" class="validate[required]" name="slider_button_name_2" placeholder="<?php echo constant('TI_PLACEHOLDER_IMAGE_SLIDER_BUTTON_NAME_2');?>" value="<?php echo $slider_button_name_2;?>"/>
	
	</div>
</div>	

<div class="control-group">
	<label class="control-label"><?php echo constant('TI_LABEL_IMAGE_SLIDER_BUTTON_NAME_2_URL');?> </label>
	<div class="controls">

	<input type="text" class="validate[required]" name="slider_button_link_2" placeholder="<?php echo constant('TI_PLACEHOLDER_IMAGE_SLIDER_BUTTON_NAME_2_URL');?>" value="<?php echo $slider_button_link_2;?>"/>
	
	</div>
</div>
							
							</div>
                       
                            
                        </div>

                           
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_IMAGE_SLIDER_EDIT');?></button>
							<input type="hidden" value="Edit Slider" name="submit">
							<input type="hidden" value="<?php echo $_GET['sid'];?>" name="slider_id">
							<a href="home-slider.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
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