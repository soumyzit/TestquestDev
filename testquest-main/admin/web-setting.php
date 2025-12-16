<?php
include('include/configure.php');
if(!in_array("15.1", $explode_permistion))//100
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
	$Home_Page_Status = isset($_POST['Home_Page_Status'])? $_POST['Home_Page_Status']: '0';	
	$g_day_time = isset($_POST['g_day_time'])? $_POST['g_day_time']: false;
	$g_phone = isset($_POST['g_phone'])? $_POST['g_phone']: false;
	$g_email = isset($_POST['g_email'])? $_POST['g_email']: false;
	$g_faculty_button = isset($_POST['g_faculty_button'])? $_POST['g_faculty_button']: 0;	
	$g_center_button = isset($_POST['g_center_button'])? $_POST['g_center_button']: 0;
	$g_student_button = isset($_POST['g_student_button'])? $_POST['g_student_button']: 0;

	$g_about_us = isset($_POST['g_about_us'])? $_POST['g_about_us']: false;

$g_whatsapp_popup_status = isset($_POST['g_whatsapp_popup_status'])? $_POST['g_whatsapp_popup_status']: 0;
$g_whatsapp_popup_effect = isset($_POST['g_whatsapp_popup_effect'])? $_POST['g_whatsapp_popup_effect']: '1';



	
	$query_update_general_setting=mysqli_query($con,"update general_setting set Home_Page_Status='".$Home_Page_Status."', g_day_time='".$g_day_time."', g_phone='".$g_phone."', g_email='".$g_email."',	g_faculty_button='".$g_faculty_button."', g_center_button='".$g_center_button."', g_student_button='".$g_student_button."', g_about_us='".$g_about_us."',g_whatsapp_popup_status='".$g_whatsapp_popup_status."',g_whatsapp_popup_effect='".$g_whatsapp_popup_effect."' where g_id=1");

	if(!empty($_FILES['g_website_logo']['name']) and $_FILES['g_website_logo']['size']>0)
	{
		
		$img_dir="../images/img/logo/";	
		list($width, $height, $type, $attr) = getimagesize($_FILES["g_website_logo"]['tmp_name']);		
		if($width<='250' && $height<='100')
		{
			$img = explode('.', $_FILES['g_website_logo']['name']);	
			$img_type=$img[1];//image type(like jpg.png,gif,bmp)
			$extension_type = strtolower($img_type);

			if(in_array($extension_type , array('jpg','jpeg', 'gif', 'png', 'bmp')))
			{
				if($extension_type=='jpg' || $extension_type=='jpeg' || $extension_type=='gif' || $extension_type=='png' || $extension_type=='bmp')
				{
					$originalImage=$img_dir.$_FILES['g_website_logo']['name'];
					$fileupload=move_uploaded_file ($_FILES['g_website_logo']['tmp_name'],$originalImage);
					if($fileupload)
					{
						$query_update_general_setting_certificate_logo=mysqli_query($con,"update general_setting set g_website_logo='".$_FILES['g_website_logo']['name']."' where g_id=1");
					}
				}
			}
		}
	}
	if($query_update_general_setting)
	{
		$message_success .= constant('TI_MESSAGE_WEBSETTING_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_WEBSETTING_EDIT_ERROR');
	}
	
}
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));

	
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="fas fa-toolbox"></i><?php echo constant('TI_SUB_HEADING1_WEBSETTING');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING1_WEBSETTING');?></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_WEBSETTING_FRONTENDWEBSITE');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="Home_Page_Status" <?php if( $query_general_setting['Home_Page_Status']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>	
							
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEBSETTING_DAYTIME')?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="g_day_time" value="<?php echo $query_general_setting['g_day_time'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_WEBSETTING_DAYTIME');?>"/>
                                </div>
                            </div>



							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEBSETTING_PHONE');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="g_phone" value="<?php echo $query_general_setting['g_phone']; ?>" placeholder="<?php echo constant('TI_PLACEHOLDER_WEBSETTING_PHONE');?>"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEBSETTING_EMAIL');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="g_email" value="<?php echo $query_general_setting['g_email']; ?>" placeholder="<?php echo constant('TI_PLACEHOLDER_WEBSETTING_EMAIL');?>"/>
                                </div>
                            </div>

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEBSETTING_FACULTU_BUTTON_STATUS');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="g_faculty_button" <?php if( $query_general_setting['g_faculty_button']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>	

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEBSETTING_CENTER_BUTTON_STATUS');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="g_center_button" <?php if( $query_general_setting['g_center_button']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>	

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEBSETTING_STUDENT_BUTTON_STATUS');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="g_student_button" <?php if( $query_general_setting['g_student_button']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>	

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEBSETTING_SITE_LOGO');?></label>
                                <div class="controls" style="width:210px;">
                                    <input type="file" class="" name="g_website_logo" id="imgInp" />
                                </div>
                            </div>
							<?php if($query_general_setting['g_website_logo']!=""){?>
                            <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls" style="width:210px;">
                                    <img id="blah" src="../images/img/logo/<?php echo $query_general_setting['g_website_logo'];?>" alt="your Logo" height="100" />
                                </div>
                            </div>
							<?php } else{?>
								<div class="control-group">
									<label class="control-label"></label>
									<div class="controls" style="width:210px;">
                                    <img id="blah" src="../images/logo/defaultlogo/your-logo.png" alt="your image" height="100" />
									</div>
								</div>
							<?php }?>


							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEBSETTING_FOOTERABOUTUS');?></label>
                                <div class="controls">
                                    <div class="box closable-chat-box">
                                        <div class="box-content">
                                                <div class="chat-message-box">
                                                <textarea name="g_about_us" id="g_about_us" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_WEBSETTING_FOOTERABOUTUS');?>"><?php echo $query_general_setting['g_about_us'];?></textarea>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEBSETTING_WHATSAPP_POPUP_STATUS');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="g_whatsapp_popup_status" <?php if( $query_general_setting['g_whatsapp_popup_status']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_WEBSETTING_WHATSAPP_POPUP_EFFECT');?></label>
                                <div class="controls">
                                    <div class="box closable-chat-box">
                                        <div class="box-content">
<select name="g_whatsapp_popup_effect" class="form-control" style="display:inline-block;">
<option value="1" <?php if($query_general_setting['g_whatsapp_popup_effect']==1){echo 'selected="selected"';}?>>Fade In & Scale</option>
<option value="2" <?php if($query_general_setting['g_whatsapp_popup_effect']==2){echo 'selected="selected"';}?>>Slide In (Right)</option>
<option value="3" <?php if($query_general_setting['g_whatsapp_popup_effect']==3){echo 'selected="selected"';}?>>Slide In (Bottom)</option>
<option value="4" <?php if($query_general_setting['g_whatsapp_popup_effect']==4){echo 'selected="selected"';}?>>Newspaper</option>
<option value="5" <?php if($query_general_setting['g_whatsapp_popup_effect']==5){echo 'selected="selected"';}?>>Fall</option>
<option value="6" <?php if($query_general_setting['g_whatsapp_popup_effect']==6){echo 'selected="selected"';}?>>Side Fall</option>
<option value="7" <?php if($query_general_setting['g_whatsapp_popup_effect']==7){echo 'selected="selected"';}?>>Rotate From Bottom</option>
<option value="8" <?php if($query_general_setting['g_whatsapp_popup_effect']==8){echo 'selected="selected"';}?>>Rotate From Left</option>
<option value="9" <?php if($query_general_setting['g_whatsapp_popup_effect']==9){echo 'selected="selected"';}?>>3D Flip Horizontal</option>
<option value="10" <?php if($query_general_setting['g_whatsapp_popup_effect']==10){echo 'selected="selected"';}?>>3D Flip Vertical</option>
<option value="11" <?php if($query_general_setting['g_whatsapp_popup_effect']==11){echo 'selected="selected"';}?>>3D Sign</option>
<option value="12" <?php if($query_general_setting['g_whatsapp_popup_effect']==12){echo 'selected="selected"';}?>>Super Scaled</option>
<option value="13" <?php if($query_general_setting['g_whatsapp_popup_effect']==13){echo 'selected="selected"';}?>>3D Split</option>
</select>
                                        </div>
                                    </div>
                                </div>
                            </div>





	




                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_WEBSETTING_UPDATE');?> </button>
							<input type="hidden" value="Update_setting" name="submit">
                        </div>
                    </form>                
                </div>                
			</div>
            
		</div>
	</div>
</div>
<script>
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function (e) {
                $('#blah').attr('src', e.target.result);
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    $("#imgInp").change(function(){
        readURL(this);
    });
</script>            </div>       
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