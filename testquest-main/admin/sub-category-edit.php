<?php
include('include/configure.php');
if(!in_array("5", $explode_permistion))//100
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

if(isset($_POST['submit'])&& $_POST['subcategories_id']!="")
{
	$subcategories_id=decrypt_string($_POST['subcategories_id']);
	$category_id = isset($_POST['category_id'])? $_POST['category_id']: false;
	$page_name = isset($_POST['page_name'])? $_POST['page_name']: '';	
	if(!empty($_POST['subject_id']))
	{
		$subject_id="";
		@$subject_select= $_POST['subject_id'];
		if( is_array($subject_select))
		{
			foreach($subject_select as $key => $val)
			{
				$subject_id .= "$val,";
			}
		}
		$subject= substr($subject_id,0,-1);
	}
	else
	{
		$subject='';
	}


	$query_update_subcategory = mysqli_query($con,"update subcategories set subjects_id='".$subject."', page_name='".$page_name."', categories_id='".$category_id."' where subcategories_id='".$subcategories_id."'");
 
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
	{
		$query_update_subcategory_desc = mysqli_query($con,"UPDATE subcategories_description SET subcategories_name='".mysqli_real_escape_string($con,$_POST['subcategories_name'][$languages[$i]['id']])."' where subcategories_id='".$subcategories_id."' and languages_id='".$languages[$i]['id']."'");     
    }	

	if(!empty($_FILES['subcategory_icon']['name']) and isset($subcategories_id))
	{
		$current_time=date("Y_m_d_h_i_s");
		$filename = $current_time.'_'.$_FILES['subcategory_icon']['name'];
		$img_dir="../images/subcategory-icon/";		
		$img = explode('.', $_FILES['subcategory_icon']['name']);	
		$img_type=$img[1];//image type(like jpg.png,gif,bmp)
		$extension_type = strtolower($img_type);
		if(in_array($extension_type , array('jpg','jpeg', 'gif', 'png', 'pdf')))
		{
			if($extension_type=='jpg' || $extension_type=='jpeg' || $extension_type=='gif' || $extension_type=='png' || $extension_type=='pdf')
			{
				$originalImage=$img_dir.$filename;
				$fileupload=move_uploaded_file ($_FILES['subcategory_icon']['tmp_name'],$originalImage);
				if($fileupload)
				{	
					$Query_Update_subcategories=mysqli_query($con,"update subcategories set subcategory_icon='".$filename."' where subcategories_id='".$subcategories_id."'");
					
				}
			}
		}		
	}

	if($query_update_subcategory)
	{
		$message_success .= constant('TI_MESSAGE_SUBCATEGORY_EDIT_SUCCESSFULLY');			
	}
	else
	{
		$error .=  constant('TI_MESSAGE_SUBCATEGORY_ERROR');
	}
}
if($_GET['scid']!="")
{
	$subcategories_id=decrypt_string($_GET['scid']);

	$query_result=mysqli_fetch_array(mysqli_query($con,"select * from subcategories where subcategories_id='".$subcategories_id."'"));

	if($query_result['subjects_id']!="")
	{
		$subject_id_explode=explode(",",$query_result['subjects_id']);				
	}
	else
	{
		$subject_id_explode=array("0");
	}

	
}

?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-cubes"></i><?php echo constant('TI_MAIN_HEADING_SUBCATEGORY');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_SUBCATEGORY');?></a>
					</li>
				</ul>	
			</div>
	<div class="box-content padded">
		<div class="tab-content">        
			<?php include("message.php");?>
			<div class="tab-pane active" id="add" style="padding: 5px">
				<form method="post" action="" class="form-horizontal validatable" enctype="multipart/form-data">
					<div class="padded">       
						<div class="control-group">
							<label class="control-label"><?php echo constant("TI_LABEL_SUBCATEGORY_SUBJECT_NAME");?></label>
                                <div class="controls">									
									<select name="subject_id[]" class="chzn-select" multiple >
									<option><?php echo constant('TI_DROPDOWN_SUBCATEGORY_QUESTION_SELECT_SUBJECT_NAME');?></option>
										<?php 
										$query=mysqli_query($con,"SELECT subjects.subjects_id, subjects.subjects_status,subjects_description.subject_name,subjects_description.languages_id FROM subjects INNER join subjects_description ON subjects.subjects_id = subjects_description.subjects_id where languages_id='".$_SESSION['admin_languages_id']."' and subjects_status=1");

										while($result_subject=mysqli_fetch_array($query))
										{
										?>
                                    		<option value="<?php echo $result_subject['subjects_id'];?>" <?php if(in_array($result_subject['subjects_id'],$subject_id_explode)){echo 'selected="selected"';}?>><?php echo $result_subject['subject_name'];?></option>											
										
								  <?php }?>                                                
                                    </select>
                                </div>
                            </div>
						</div>
						<div class="padded">       
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_SUBCATEGORY_CATEGORY_NAME');?></label>
                                <div class="controls">
									<select name="category_id"  class="chzn-select">
									<option><?php echo constant('TI_DROPDOWN_CATEGORY_NAME');?></option>
										<?php 						

										$query_category=mysqli_query($con,"SELECT catigories.categories_id, catigories.categories_status,catigories_description.categories_name,catigories_description.languages_id FROM catigories INNER join catigories_description ON catigories.categories_id = catigories_description.categories_id where languages_id='".$_SESSION['admin_languages_id']."' and categories_status=1");

										while($result_category=mysqli_fetch_array($query_category))
										{
										?>
                                    	<option value="<?php echo $result_category['categories_id'];?>" <?php if($result_category['categories_id']==$query_result['categories_id']){echo "selected='selected'";}?>><?php echo $result_category['categories_name'];?></option>
										
										<?php }?>
                                                
                                    </select>
                                </div>
                            </div>
						</div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_SUBCATEGORY_SUBCATEGORY_NAME');?></label>
                                <div class="controls">                                    
								<?php
								   for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
								   {
									   if($_GET['scid']!="")
										{
											$subcategories_id=decrypt_string($_GET['scid']);
											$query_result_des=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM subcategories_description where subcategories_id='".$subcategories_id."' and languages_id='".$languages[$i]['id']."'"));

										}


									?>
									<input type="text" class="validate[required]" name="subcategories_name[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_SUBCATEGORY_SUBCATEGORYNAME');?>" value="<?php echo $query_result_des['subcategories_name'];?>"/>&nbsp;&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>

									<?php														 
									}
									?>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_SUBCATEGORY_SUBCATEGORY_ICON');?></label>
                                <div class="controls">                                    
									<input type="file" name="subcategory_icon">
                                </div>
                            </div>
                        </div>
						<?php if(!empty($query_result['subcategory_icon'])){?>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">                                    
								<img src="../images/subcategory-icon/<?php echo $query_result['subcategory_icon'];?>" width="50">
                                </div>
                            </div>
                        </div>
						<?php } ?>
					<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_SUBCATEGORY_SUBCATEGORY_PAGENAME');?></label>
                                <div class="controls">                                    
									<input type="text" name="page_name" value="<?php echo $query_result['page_name'];?>">
                                </div>
                            </div>
                        </div>

					<div class="form-actions">
						<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_SUBCATEGORY_EDIT_CATEGORY');?> </button>
						<input type="hidden" value="edit sub category" name="submit">
						<input type="hidden" value="<?php echo $_GET['scid'];?>" name="subcategories_id">
						<a href="sub-category.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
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