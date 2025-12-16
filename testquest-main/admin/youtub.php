<?php
include('include/configure.php');
if(!in_array("15.2.5", $explode_permistion))//100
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
	$youtub_video = isset($_POST['youtub_video'])? $_POST['youtub_video']: false;
	$youtub_video_status = isset($_POST['youtub_video_status'])? $_POST['youtub_video_status']: '0';

	$query_update_video=mysqli_query($con,"update number set youtub_video='".$youtub_video."', youtub_video_status='".$youtub_video_status."' where number_id=1");


	if($_FILES['youtub_img_1']['name']!="")
	{	
		//$current_date_1=date("Y-m-d");
		$current_time_1=date("Y_m_d_h_i_s");
		$filename_1 = $current_time_1.'_'.$_FILES['youtub_img_1']['name'];
		$img_dir_1="../images/img/number/";
		
		
		$img_1 = explode('.', $_FILES['youtub_img_1']['name']);	
		$img_type_1=$img_1[1];//image type(like jpg.png,gif,bmp)
		$extension_type_1 = strtolower($img_type_1);

		if(in_array($extension_type_1 , array('jpg','jpeg', 'gif', 'png', 'bmp')))
		{
			if($extension_type_1=='jpg' || $extension_type_1=='jpeg' || $extension_type_1=='gif' || $extension_type_1=='png' || $extension_type_1=='bmp')
			{
				$originalImage_1=$img_dir_1.$filename_1;
				$fileupload_1=move_uploaded_file ($_FILES['youtub_img_1']['tmp_name'],$originalImage_1);
				if($fileupload_1)
				{
					$query_update_img_1=mysqli_query($con,"update number set youtub_img_1='".$filename_1."' where number_id=1");
				}
			}
		}
		
	}

	if($query_update_video)
	{
		$message_success .= constant('TI_MESSAGE_YOUTUB_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_YOUTUB_EDIT_ERROR');
	}
}

$query_number=mysqli_fetch_array(mysqli_query($con,"select * from number where number_id=1"));

	
?>
<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="fab fa-youtube"></i><?php echo constant('TI_MAIN_HEADING_YOUTUB');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING1_YOUTUB');?></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_YOUTUB_LINK');?> </label>
                                <div class="controls">
                                    <input type="text" class="validate[required]" name="youtub_video" value="<?php echo $query_number['youtub_video'];?>" placeholder="<?php echo constant('TI_PLACEHOLDER_YOUTUB_LINK');?>"/>
                                </div>
                            </div>
							
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_YOUTUB_IMAGES');?></label>
                                <div class="controls" style="width:210px;">
                                    <input type="file" class="" name="youtub_img_1" id="imgInp" />
                                </div>
                            </div>
							<?php if($query_number['youtub_img_1']!=""){?>
                            <div class="control-group">
                                <label class="control-label"></label>
                                <div class="controls" style="width:210px;">
                                    <img id="blah" src="../images/img/number/<?php echo $query_number['youtub_img_1'];?>" alt="First Image" height="100" />
                                </div>
                            </div>
							<?php }?>
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_YOUTUB_STATUS');?> </label>
                                <div class="controls">
                                   <input type="checkbox"  name="youtub_video_status" <?php if( $query_number['youtub_video_status']==1){echo 'checked';}?> value="1"/>
                                </div>
                            </div>

                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_YOUTUB_UPDATE');?> </button>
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