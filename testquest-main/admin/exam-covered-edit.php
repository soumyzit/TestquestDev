<?php
include('include/configure.php');
if(!in_array("15.2.8", $explode_permistion))//100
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
if(isset($_POST['submit'])&& $_POST['ec_id']!="")
{	
	$ec_id = isset($_POST['ec_id'])? decrypt_string($_POST['ec_id']): false;	
	$URL = isset($_POST['URL'])? $_POST['URL']: false;

	$query_update = mysqli_query($con,"update exam_covered set URL='".$URL."' where ec_id='".$ec_id."'"); 

	if($_FILES['img_1']['name']!="")
	{	
		//$current_date_1=date("Y-m-d");
		$current_time_1=date("Y_m_d_h_i_s");
		$filename_1 = $current_time_1.'_'.$_FILES['img_1']['name'];
		$img_dir_1="../images/img/exam_corved/";	
		
		$img_1 = explode('.', $_FILES['img_1']['name']);	
		$img_type_1=$img_1[1];//image type(like jpg.png,gif,bmp)
		$extension_type_1 = strtolower($img_type_1);

		if(in_array($extension_type_1 , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type_1=='jpg' || $extension_type_1=='jpeg' || $extension_type_1=='gif' || $extension_type_1=='png' || $extension_type_1=='bmp')
			{
				$originalImage_1=$img_dir_1.$filename_1;
				$fileupload_1=move_uploaded_file ($_FILES['img_1']['tmp_name'],$originalImage_1);
				if($fileupload_1)
				{
					$query_update_img_icon=mysqli_query($con,"update exam_covered set img_1='".$filename_1."' where ec_id='".$ec_id."'");
				}
			}
		}
		
	}
	if($_FILES['img_2']['name']!="")
	{	
		//$current_date_1=date("Y-m-d");
		$current_time_2=date("Y_m_d_h_i_s");
		$filename_2 = $current_time_2.'_'.$_FILES['img_2']['name'];
		$img_dir_2="../images/img/exam_corved/";	
		
		$img_2 = explode('.', $_FILES['img_2']['name']);	
		$img_type_2=$img_2[1];//image type(like jpg.png,gif,bmp)
		$extension_type_2 = strtolower($img_type_2);

		if(in_array($extension_type_2 , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type_2=='jpg' || $extension_type_2=='jpeg' || $extension_type_2=='gif' || $extension_type_2=='png' || $extension_type_2=='bmp')
			{
				$originalImage_2=$img_dir_2.$filename_2;
				$fileupload_2=move_uploaded_file ($_FILES['img_2']['tmp_name'],$originalImage_2);
				if($fileupload_2)
				{
					$query_update_img_icon=mysqli_query($con,"update exam_covered set img_2='".$filename_2."' where ec_id='".$ec_id."'");
				}
			}
		}
		
	}
	
	if($query_update)
	{
		$message_success .=constant('TI_MESSAGE_EXAMCOVERED_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .= constant('TI_MESSAGE_EXAMCOVERED_EDIT_ERROR');
	}
	
}
if($_GET['ecid']!="")
{
	$ec_id=decrypt_string($_GET['ecid']);
	$query=mysqli_query($con,"select * from exam_covered where ec_id='".$ec_id."'");	
	$result=mysqli_fetch_array($query);
}

?>

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="fas fa-atom"></i>
                        <?php echo constant('TI_MAIN_HEADING_EXAMCOVERED');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_EXAMCOVERED');?></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAMCOVERED_IMAGE');?></label>
                                <div class="controls">
                                    <input type="file" class="" name="img_1" id="img_1" />
                                </div> 
                            </div>
							<?php if($result['img_1']!=""){?>
							<div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">
                                    <img src="../images/img/exam_corved/<?php echo $result['img_1'];?>">
                                </div> 
                            </div>

							<?php } ?>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAMCOVERED_IMAGEHOVER');?></label>
                                <div class="controls">
                                    <input type="file" class="" name="img_2" id="img_2" />
                                </div> 
                            </div>
							<?php if($result['img_2']!=""){?>
							<div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">
                                    <img src="../images/img/exam_corved/<?php echo $result['img_2'];?>">
                                </div> 
                            </div>

							<?php } ?>
							 <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_EXAMCOVERED_URL');?> </label>
                                <div class="controls">

								<input type="text" class="validate[required]" name="URL" placeholder="<?php echo constant('TI_PLACEHOLDER_EXAMCOVERED_URL');?>" value="<?php echo $result['URL'];?>"/>
								
                                </div>
                            </div>
                        </div>


						<div class="form-actions">
							<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_EXAMCOVERED_EDIT');?></button>
							<a href="exam-covered.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
							<input type="hidden" value="<?php echo constant('TI_BUTTON_EXAMCOVERED_EDIT');?>" name="submit">
							<input type="hidden" value="<?php echo encrypt_string($result['ec_id']);?>" name="ec_id">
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