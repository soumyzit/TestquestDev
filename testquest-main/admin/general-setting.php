<?php
include('include/configure.php');
if(!in_array("16.1", $explode_permistion))//100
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
	$g_timezone = isset($_POST['g_timezone'])? $_POST['g_timezone']: false;	
	$g_organization = isset($_POST['g_organization'])? $_POST['g_organization']: false;
	$g_copyright = isset($_POST['g_copyright'])? $_POST['g_copyright']: false;
	$g_address = isset($_POST['g_address'])? $_POST['g_address']: false;
	$g_phone = isset($_POST['g_phone'])? $_POST['g_phone']: false;	
	$g_certificate_content = isset($_POST['g_certificate_content'])? $_POST['g_certificate_content']: 'Not for use';
	$g_text_signature = isset($_POST['g_text_signature'])? $_POST['g_text_signature']: false;
	$g_url = isset($_POST['g_url'])? $_POST['g_url']: false;

	$front_student_register_status = isset($_POST['front_student_register_status'])? $_POST['front_student_register_status']: '0';
	$front_center_register_status = isset($_POST['front_center_register_status'])? $_POST['front_center_register_status']: '0';

	$Home_Page_Status = isset($_POST['Home_Page_Status'])? $_POST['Home_Page_Status']: 0;

	$student_reg_wallet_promo_status = isset($_POST['student_reg_wallet_promo_status'])? $_POST['student_reg_wallet_promo_status']: 0;
	$student_reg_wallet_promo_amount = isset($_POST['student_reg_wallet_promo_amount'])? $_POST['student_reg_wallet_promo_amount']: 0;

	$query_update_general_setting=mysqli_query($con,"update general_setting set g_timezone='".$g_timezone."',g_organization='".$g_organization."',g_copyright='".$g_copyright."',g_address='".$g_address."',	g_phone='".$g_phone."', g_certificate_content='".$g_certificate_content."', g_text_signature='".$g_text_signature."',g_url='".$g_url."', front_student_register_status='".$front_student_register_status."', front_center_register_status='".$front_center_register_status."', Home_Page_Status='".$Home_Page_Status."', student_reg_wallet_promo_status='".$student_reg_wallet_promo_status."', student_reg_wallet_promo_amount='".$student_reg_wallet_promo_amount."' where g_id=1");
	$lastinsertid=mysqli_insert_id($con);


	if(!empty($_FILES['g_logo']['name']))
	{		
		$img_dir="../images/logo/";	
		list($width, $height, $type, $attr) = getimagesize($_FILES["g_logo"]['tmp_name']);
		

		if($width<='200' && $height<='200')
		{
			$img = explode('.', $_FILES['g_logo']['name']);	

			$img_type=$img[1];//image type(like jpg.png,gif,bmp)
			$extension_type = strtolower($img_type);

			if(in_array($extension_type , array('jpg','jpeg', 'gif', 'png', 'bmp')))
			{
				if($extension_type=='jpg' || $extension_type=='jpeg' || $extension_type=='gif' || $extension_type=='png' || $extension_type=='bmp')
				{
					$originalImage=$img_dir.$_FILES['g_logo']['name'];
					$fileupload=move_uploaded_file ($_FILES['g_logo']['tmp_name'],$originalImage);
					if($fileupload)
					{
						$query_update_general_setting_logo=mysqli_query($con,"update general_setting set g_logo='".$_FILES['g_logo']['name']."' where g_id=1");
					}
				}
			}
		}
	}



	if(!empty($_FILES['g_favicon']['name']))
	{		
		$img_dir="../images/logo/favicon/";	
		list($width, $height, $type, $attr) = getimagesize($_FILES["g_favicon"]['tmp_name']);
		$img = explode('.', $_FILES['g_favicon']['name']);	

		$img_type=$img[1];//image type(like jpg.png,gif,bmp)
		$extension_type = strtolower($img_type);
		if(in_array($extension_type , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type=='jpg' || $extension_type=='jpeg' || $extension_type=='gif' || $extension_type=='png' || $extension_type=='bmp')
			{
				$originalImage=$img_dir.$_FILES['g_favicon']['name'];
				$fileupload=move_uploaded_file ($_FILES['g_favicon']['tmp_name'],$originalImage);
				if($fileupload)
				{
					$query_update_general_setting_logo=mysqli_query($con,"update general_setting set g_favicon='".$_FILES['g_favicon']['name']."' where g_id=1");
				}
			}
		}
	}
	
	if(!empty($_FILES['g_certificate_logo']['name']))
	{
		
		$img_dir="../images/certificate_logo/";	
		list($width, $height, $type, $attr) = getimagesize($_FILES["g_certificate_logo"]['tmp_name']);		
		if($width<='200' && $height<='200')
		{
			$img = explode('.', $_FILES['g_certificate_logo']['name']);	
			$img_type=$img[1];//image type(like jpg.png,gif,bmp)
			$extension_type = strtolower($img_type);

			if(in_array($extension_type , array('jpg','jpeg', 'gif', 'png', 'bmp')))
			{
				if($extension_type=='jpg' || $extension_type=='jpeg' || $extension_type=='gif' || $extension_type=='png' || $extension_type=='bmp')
				{
					$originalImage=$img_dir.$_FILES['g_certificate_logo']['name'];
					$fileupload=move_uploaded_file ($_FILES['g_certificate_logo']['tmp_name'],$originalImage);
					if($fileupload)
					{
						$query_update_general_setting_certificate_logo=mysqli_query($con,"update general_setting set g_certificate_logo='".$_FILES['g_certificate_logo']['name']."' where g_id=1");
					}
				}
			}
		}
	}

	if(!empty($_FILES['g_signature']['name']))
	{
		
		$img_dir="../images/signature/";	
		list($width, $height, $type, $attr) = getimagesize($_FILES["g_signature"]['tmp_name']);		
		if($width<='200' && $height<='200')
		{
			$img = explode('.', $_FILES['g_signature']['name']);	
			$img_type=$img[1];//image type(like jpg.png,gif,bmp)
			$extension_type = strtolower($img_type);

			if(in_array($extension_type , array('jpg','jpeg', 'gif', 'png', 'bmp')))
			{
				if($extension_type=='jpg' || $extension_type=='jpeg' || $extension_type=='gif' || $extension_type=='png' || $extension_type=='bmp')
				{
					$originalImage=$img_dir.$_FILES['g_signature']['name'];
					$fileupload=move_uploaded_file ($_FILES['g_signature']['tmp_name'],$originalImage);
					if($fileupload)
					{
						$query_update_general_setting_signature=mysqli_query($con,"update general_setting set g_signature='".$_FILES['g_signature']['name']."' where g_id=1");
					}
				}
			}
		}
	}

	if($query_update_general_setting)
	{
		$message_success .= constant('TI_MESSAGE_GENERAL_SETTING_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_GENERAL_SETTING_ERROR');
	}
	
}
$query_general_setting=mysqli_fetch_array(mysqli_query($con,"select * from general_setting where g_id=1"));

	
?>

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-cog"></i><?php echo constant('TI_MAIN_HEADING_GENERAL_SETTING');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING1_GENERAL_SETTING');?></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_WEBSITENAME');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="g_url" value="<?php echo $query_general_setting['g_url'];?>"/>
                                </div>
                            </div>	
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_WEBSITE_ON');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="Home_Page_Status" <?php if( $query_general_setting['Home_Page_Status']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>	
							

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_ORGANIZATION');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="g_organization" value="<?php echo $query_general_setting['g_organization']; ?>"/>
                                </div>
                            </div>	
							 

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_ADDRESS');?> </label>
                                <div class="controls">
                                    <textarea name="g_address"><?php echo $query_general_setting['g_address']; ?></textarea>
                                </div>
                            </div>

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_PHONENO');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="g_phone" value="<?php echo $query_general_setting['g_phone']; ?>"/>
                                </div>
                            </div>

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_SITE_LOGO');?></label>
                                <div class="controls" >
                                    <input type="file" class="" name="g_logo" id="imgInp" /><br><b><?php echo constant('TI_INFORMATION_GENERAL_SETTING_SITE_LOGO');?></b>
                                </div>
                            </div>
							<?php if($query_general_setting['g_logo']!=""){?>
                            <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">
                                    <img id="blah" src="../images/logo/<?php echo $query_general_setting['g_logo'];?>" alt="your Logo" height="100" />
                                </div>
                            </div>
							<?php } else{?>
								<div class="control-group">
									<label class="control-label"></label>
									<div class="controls">
                                    <img id="blah" src="../images/logo/defaultlogo/your-logo.png" alt="your image" height="100" />
									</div>
								</div>
							<?php }?>




							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_FAVICON');?></label>
                                <div class="controls">
                                    <input type="file" class="" name="g_favicon" id="imgInp"/>
                                </div>
                            </div>
							<?php if($query_general_setting['g_favicon']!=""){?>
                            <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls" >
                                    <img id="blah" src="../images/logo/favicon/<?php echo $query_general_setting['g_favicon'];?>" alt="Favicon" height="100" />
                                </div>
                            </div>
							<?php } else{?>
								<div class="control-group">
									<label class="control-label"></label>
									<div class="controls" >
                                    <img id="blah" src="../images/logo/defaultfavicon/favicon.png" alt="Favicon" height="100" />
									</div>
								</div>
							<?php }?>





							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_COPYRIGHT');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="g_copyright" value="<?php echo $query_general_setting['g_copyright']; ?>"/>
                                </div>
                            </div>	
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_TIMEZONE');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="g_timezone" value="<?php echo $query_general_setting['g_timezone']; ?>"/><br><?php echo constant('TI_INFORMATION_GENERAL_SETTING_GET_TIME_ZONE');?>
                                </div>
                            </div>
							 

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_CERTIFICATE_LOGO');?></label>
                                <div class="controls">
                                    <input type="file" class="" name="g_certificate_logo" id="imgInp" /><br><b><?php echo constant('TI_INFORMATION_GENERAL_SETTING_CERTIFICATE_LOGO');?></b>
                                </div>
                            </div>
							<?php if($query_general_setting['g_certificate_logo']!=""){?>
                            <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">
                                    <img id="blah" src="../images/certificate_logo/<?php echo $query_general_setting['g_certificate_logo'];?>" alt="your Logo" height="100" />
                                </div>
                            </div>
							<?php } else{?>
								<div class="control-group">
									<label class="control-label"></label>
									<div class="controls">
                                    <img id="blah" src="../images/default/Certificate Logo.png" alt="your image" height="100" />
									</div>
								</div>
							<?php }?>						
           
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_CERTIFICATER_SIGNATURE');?></label>
                                <div class="controls" >
                                    <input type="file" class="" name="g_signature" id="imgInp" /><br><b><?php echo constant('TI_INFORMATION_GENERAL_SETTING_CERTIFICATER_SIGNATURE');?></b>
                                </div>
                            </div>
							<?php if($query_general_setting['g_signature']!=""){?>
                            <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls">
                                    <img id="blah" src="../images/signature/<?php echo $query_general_setting['g_signature'];?>" alt="your Logo" height="100" />
                                </div>
                            </div>
							<?php } else{?>
								<div class="control-group">
									<label class="control-label"></label>
									<div class="controls">
                                    <img id="blah" src="../images/default/signature.png" alt="your image" height="100" />
									</div>
								</div>
							<?php }?>
                         
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_INFORMATION_GENERAL_SETTING_TEXT_FOR_SIGNATURE');?></label>
                                <div class="controls">
                                    <div class="box closable-chat-box">
                                        <div class="box-content">
                                                <div class="chat-message-box">
                                                <textarea name="g_text_signature" id="text_for_signature" rows="5" placeholder="add certificate"><?php echo $query_general_setting['g_text_signature'];?></textarea>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>	                 
							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_PROMO_WALLET_STATUS');?></label>
								<div class="controls">
								<input type="checkbox" name="student_reg_wallet_promo_status"  value="1"   <?php if( $query_general_setting['student_reg_wallet_promo_status']==1){echo 'checked';}?>/>
								</div>
							</div>

								                  
								<div class="control-group">
									<label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_PROMO_AMOUNT');?></label>
									<div class="controls">
									<input type="text" name="student_reg_wallet_promo_amount" class="validate[required]" placeholder="<?php echo constant('TI_PLACEHOLDER_GENERAL_SETTING_PROMO_AMOUNT');?>" value="<?php echo $query_general_setting['student_reg_wallet_promo_amount'];?>"/>			
									</div>
								</div>
							







							
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_FORNT_STUDENT');?> </label>
                                <div class="controls">
                                    <input type="checkbox"  name="front_student_register_status" <?php if( $query_general_setting['front_student_register_status']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>

							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_GENERAL_SETTING_FORNT_CENTER');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="front_center_register_status" <?php if( $query_general_setting['front_center_register_status']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>

                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_GENERAL_SETTING_UPDATE');?> </button>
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