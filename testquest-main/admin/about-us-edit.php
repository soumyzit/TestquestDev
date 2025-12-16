<?php
include('include/configure.php');
if(!in_array("15.3.1", $explode_permistion))//100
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
if(isset($_POST['submit'])&& $_POST['about_id']!="")
{	
	$about_id = isset($_POST['about_id'])? decrypt_string($_POST['about_id']): false;	
	$about_title = isset($_POST['about_title'])? mysqli_real_escape_string($con,$_POST['about_title']): false;	
	$about_text = isset($_POST['about_text'])? mysqli_real_escape_string($con,$_POST['about_text']): false;
	$query_update = mysqli_query($con,"update about set about_title='".$about_title."', about_text='".$about_text."' where about_id='".$about_id."'"); 		
	if($query_update)
	{
		$message_success .=constant('TI_MESSAGE_ABOUT_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .= constant('TI_MESSAGE_ABOUT_EDIT_ERROR');
	}
	
}
if($_GET['aid']!="")
{
	$about_id=decrypt_string($_GET['aid']);
	$query=mysqli_query($con,"select * from about where about_id='".$about_id."'");	
	$result=mysqli_fetch_array($query);
}

?>

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="fas fa-infinity"></i> <?php echo constant('TI_MAIN_HEADING_ABOUT');?></h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_ABOUT');?></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_ABOUT_TITLE');?></label>
                                <div class="controls">

								<input type="text" class="validate[required]" name="about_title" placeholder="<?php echo constant('TI_PLACEHOLDER_ABOUT_TITLE');?>"  value="<?php echo $result['about_title'];?>"/>
								
                                </div>
                            </div>	                      

                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_ABOUT_TEXT');?></label>
                                <div class="controls">
                                     <div class="box closable-chat-box">
                                        <div class="box-content">
											<div class="chat-message-box">

											<textarea rows="5" cols="50" name="about_text" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_ABOUT_TEXT');?>"><?php echo $result['about_text'];?></textarea>
											</div>	
											                                             
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
						<div class="form-actions">
							<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_ABOUT_EDIT_ABOUTUS');?></button>
							<a href="about-us.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
							<input type="hidden" value="Edit About" name="submit">
							<input type="hidden" value="<?php echo encrypt_string($result['about_id']);?>" name="about_id">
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