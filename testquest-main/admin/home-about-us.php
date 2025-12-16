<?php
include('include/configure.php');
if(!in_array("15.2.3", $explode_permistion))//100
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
	$about_txt = isset($_POST['about_txt'])? $_POST['about_txt']: false;	
	$about_status = isset($_POST['about_status'])? $_POST['about_status']: '0';
	
	$query_update_number=mysqli_query($con,"update number set about_txt='".$about_txt."', about_status='".$about_status."' where number_id=1");


	if($_FILES['about_img_1']['name']!="")
	{	
		//$current_date_1=date("Y-m-d");
		$current_time_1=date("Y_m_d_h_i_s");
		$filename_1 = $current_time_1.'_'.$_FILES['about_img_1']['name'];
		$img_dir_1="../images/img/number/";
		
		
		$img_1 = explode('.', $_FILES['about_img_1']['name']);	
		$img_type_1=$img_1[1];//image type(like jpg.png,gif,bmp)
		$extension_type_1 = strtolower($img_type_1);

		if(in_array($extension_type_1 , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type_1=='jpg' || $extension_type_1=='jpeg' || $extension_type_1=='gif' || $extension_type_1=='png' || $extension_type_1=='bmp')
			{
				$originalImage_1=$img_dir_1.$filename_1;
				$fileupload_1=move_uploaded_file ($_FILES['about_img_1']['tmp_name'],$originalImage_1);
				if($fileupload_1)
				{
					$query_update_img_1=mysqli_query($con,"update number set about_img_1='".$filename_1."' where number_id=1");
				}
			}
		}
		
	}


	if($query_update_number)
	{
		$message_success .= constant('TI_MESSAGE_HOMEABOUT_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_HOMEABOUT_EDIT_ERROR');
	}
	
}
$query_number=mysqli_fetch_array(mysqli_query($con,"select * from number where number_id=1"));

	
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="fas fa-gem"></i><?php echo constant('TI_MAIN_HEADING_HOMEABOUT');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_HOMEABOUT_ABOUT');?></a>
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
							<label class="control-label"><?php echo constant('TI_LABEL_HOMEABOUT_TEXT');?></label>
							<div class="controls">
								<div class="box closable-chat-box">
									<div class="box-content">	
										<div class="chat-message-box">
											<textarea  name="about_txt" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_HOMEABOUT_TEXT');?>"><?php echo $query_number['about_txt'];?></textarea>
											<script>
											CKEDITOR.replace( "about_txt");
											 CKEDITOR.config.allowedContent = true;
											</script>
										</div>		
									</div>
								</div>
							</div>
						</div>							
							
							
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_HOMEABOUT_IMAGES');?></label>
                                <div class="controls" style="width:210px;">
                                    <input type="file" class="" name="about_img_1" id="imgInp" />
                                </div>
                            </div>
							<?php if($query_number['about_img_1']!=""){?>
                            <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls" style="width:210px;">
                                    <img id="blah" src="../images/img/number/<?php echo $query_number['about_img_1'];?>" alt="First Image" height="100" />
                                </div>
                            </div>
							<?php }?>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_HOMEABOUT_STATUS');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="about_status" <?php if( $query_number['about_status']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_HOMEABOUT_EDIT_ABOUTUS');?> </button>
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