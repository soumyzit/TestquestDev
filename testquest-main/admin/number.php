<?php
include('include/configure.php');
if(!in_array("15.2.4", $explode_permistion))//100
{
	redirect_to("dashboard.php");
}
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$message_success='';
$error='';

if(isset($_POST['submit']))
{
	$first_number = isset($_POST['first_number'])? $_POST['first_number']: false;	
	$first_text = isset($_POST['first_text'])? $_POST['first_text']: false;
	$second_number = isset($_POST['second_number'])? $_POST['second_number']: false;
	$second_text = isset($_POST['second_text'])? $_POST['second_text']: false;
	$third_number = isset($_POST['third_number'])? $_POST['third_number']: false;	
	$third_text = isset($_POST['third_text'])? $_POST['third_text']: false;
	$four_number = isset($_POST['four_number'])? $_POST['four_number']: false;
	$four_text = isset($_POST['four_text'])? $_POST['four_text']: false;

	$number_status = isset($_POST['number_status'])? $_POST['number_status']: '0';


	$query_update_number=mysqli_query($con,"update number set first_number='".$first_number."', first_text='".$first_text."', second_number='".$second_number."', second_text='".$second_text."',	third_number='".$third_number."', third_text='".$third_text."', four_number='".$four_number."', four_text='".$four_text."',  number_status='".$number_status."' where number_id=1");


	if($_FILES['img_1']['name']!="")
	{	
		//$current_date_1=date("Y-m-d");
		$current_time_1=date("Y_m_d_h_i_s");
		$filename_1 = $current_time_1.'_'.$_FILES['img_1']['name'];
		$img_dir_1="../images/img/number/";		
		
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
					$query_update_img_1=mysqli_query($con,"update number set img_1='".$filename_1."' where number_id=1");
				}
			}
		}
		
	}
	
	if($_FILES['img_2']['name']!="")
	{
		//$current_date=date("Y-m-d");
		$current_time_2=date("Y_m_d_h_i_s");
		$filename_2 = $current_time_2.'_'.$_FILES['img_2']['name'];
		$img_dir_2="../images/img/number/";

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
					$query_update_img_2=mysqli_query($con,"update number set img_2='".$filename_2."' where number_id=1");
				}
			}
		}
		
	}

	if($_FILES['img_3']['name']!="")
	{	
		//$current_date=date("Y-m-d");
		$current_time_3=date("Y_m_d_h_i_s");
		$filename_3= $current_time_3.'_'.$_FILES['img_3']['name'];
		$img_dir_3="../images/img/number/";		
		
		$img_3 = explode('.', $_FILES['img_3']['name']);	
		$img_type_3=$img_3[1];//image type(like jpg.png,gif,bmp)
		$extension_type_3 = strtolower($img_type_3);

		if(in_array($extension_type_3 , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type_3=='jpg' || $extension_type_3=='jpeg' || $extension_type_3=='gif' || $extension_type_3=='png' || $extension_type_3=='bmp')
			{
				$originalImage_3=$img_dir_3.$filename_3;
				$fileupload_3=move_uploaded_file ($_FILES['img_3']['tmp_name'],$originalImage_3);
				if($fileupload_3)
				{
					$query_update_img_3=mysqli_query($con,"update number set img_3='".$filename_3."' where number_id=1");
				}
			}
		}
		
	}

	if($query_update_number)
	{
		$message_success .= constant('TI_MESSAGE_COUNTER_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_COUNTER_EDIT_ERROR');
	}
	
}
$query_number=mysqli_fetch_array(mysqli_query($con,"select * from number where number_id=1"));

	
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="fas fa-info-circle"></i><?php echo constant('TI_MAIN_HEADING_COUNTER');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING1_COUNTER');?></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_COUNTER_1');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="first_number" value="<?php echo $query_number['first_number'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_COUNTER_1');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_COUNTER_TEXT_1');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="first_text" value="<?php echo $query_number['first_text'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_COUNTER_TEXT_1');?>"/>
                                </div>
                            </div>	

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_COUNTER_2');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="second_number" value="<?php echo $query_number['second_number'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_COUNTER_2');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_COUNTER_TEXT_2');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="second_text" value="<?php echo $query_number['second_text'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_COUNTER_TEXT_2');?>"/>
                                </div>
                            </div>	

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_COUNTER_3');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="third_number" value="<?php echo $query_number['third_number'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_COUNTER_3');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_COUNTER_TEXT_3');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="third_text" value="<?php echo $query_number['third_text'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_COUNTER_TEXT_3');?>"/>
                                </div>
                            </div>	
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_COUNTER_4');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="four_number" value="<?php echo $query_number['four_number'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_COUNTER_4');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_COUNTER_TEXT_4');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="four_text" value="<?php echo $query_number['four_text'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_COUNTER_TEXT_4');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_COUNTER_STATUS');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="number_status" <?php if( $query_number['number_status']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>						

							


							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_COUNTER_IMAGE_1');?></label>
                                <div class="controls" style="width:210px;">
                                    <input type="file" class="" name="img_1" id="imgInp" />
                                </div>
                            </div>
							<?php if($query_number['img_1']!=""){?>
                            <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls" style="width:210px;">
                                    <img id="blah" src="../images/img/number/<?php echo $query_number['img_1'];?>" alt="First Image" height="100" />
                                </div>
                            </div>
							<?php }?>

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_COUNTER_IMAGE_2');?></label>
                                <div class="controls" style="width:210px;">
                                    <input type="file" class="" name="img_2" id="imgInp" />
                                </div>
                            </div>
							<?php if($query_number['img_2']!=""){?>
                            <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls" style="width:210px;">
                                    <img id="blah" src="../images/img/number/<?php echo $query_number['img_2'];?>" alt="your Logo" height="100" />
                                </div>
                            </div>
							<?php } ?>						
							
                       
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_COUNTER_Image_3');?></label>
                                <div class="controls" style="width:210px;">
                                    <input type="file" class="" name="img_3" id="imgInp" />
                                </div>
                            </div>
							<?php if($query_number['img_3']!=""){?>
                            <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls" style="width:210px;">
                                    <img id="blah" src="../images/img/number/<?php echo $query_number['img_3'];?>" alt="your Logo" height="100" />
                                </div>
                            </div>
							<?php } ?>
                         
							
							
							
							

                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_COUNTER_UPDATE');?> </button>
							<input type="hidden" value="Update_setting" name="submit">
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
        <button class="btn btn-gray" onclick="custom_print('frame1')"><?php echo constant('TI_PRINT');?></button>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_CLOSE');?></button>
    </div>
</div>
<!-----------HIDDEN MODAL DELETE CONFIRMATION - COMMON IN ALL PAGES ------>
<div id="modal-delete" class="modal hide fade" style="height:140px;">
    <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
        <h6 id="modal-tablesLabel"> <i class="icon-info-sign"></i></h6>
	</div>
  <div class="modal-delete-body" id="modal-body-delete"><?php echo constant('TI_DELETE_DATA');?></div>
    <div class="modal-footer">
    	<a href="" id="delete_link" class="btn btn-red" ><?php echo constant('CONFIRME');?></a>
        <button class="btn btn-default" data-dismiss="modal"><?php echo constant('TI_CANCEL');?></button>
    </div>
</div>

<script>
function modal(param1 ,param2 ,param3)
{
	

		document.getElementById('modal-body').innerHTML = 
		'<iframe id="frame1" src="edit_teacher.php?t_id='+param2+'/'+param3+'" width="100%" height="400" frameborder="0"></iframe>';

	document.getElementById('modal-tablesLabel').innerHTML = param1.replace("_"," ");
}

function modal_delete(param1)
{
	document.getElementById('delete_link').href = param1;
}

/////////////PRINT A DIV FUNCTION////////////////

function custom_print(div_id)
{
	var mywindow = window.open('', 'my div', 'height=400,width=600');
	mywindow.document.write(document.getElementById(div_id).contentWindow.document.head.innerHTML);
	mywindow.document.write(document.getElementById(div_id).contentWindow.document.body.innerHTML); 
	mywindow.print();
	mywindow.close();
	return true;
}

</script>
 
</html>