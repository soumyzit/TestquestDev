<?php
include('include/configure.php');
if(!in_array("15.3.2", $explode_permistion))//100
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
if(isset($_POST['submit'])&& $_POST['story_id']!="")
{	
	$story_id = isset($_POST['story_id'])? decrypt_string($_POST['story_id']): false;	
	
	$fontawesome_icon = isset($_POST['fontawesome_icon'])? $_POST['fontawesome_icon']: false;	
	$title = isset($_POST['title'])?  mysqli_real_escape_string($con,$_POST['title']): false;	
	$story_year = isset($_POST['story_year'])? $_POST['story_year']: false;	
	$smalltext = isset($_POST['smalltext'])?  mysqli_real_escape_string($con,$_POST['smalltext']): false;	

	$query_update = mysqli_query($con,"update about_story set story_fontawesome_icon='".$fontawesome_icon."', story_title='".$title."', story_year='".$story_year."', story_smalltext='".$smalltext."' where story_id='".$story_id."'"); 	
	if($query_update)
	{
		$message_success .=constant('TI_MESSAGE_STORY_EDIT_SUCCESSFULLY');
	}
	else
	{
		$error .= constant('TI_MESSAGE_STORY_EDIT_ERROR');
	}
	
}
if($_GET['ssid']!="")
{
	$story_id=decrypt_string($_GET['ssid']);
	$query=mysqli_query($con,"select * from about_story where story_id='".$story_id."'");	
	$result=mysqli_fetch_array($query);
}

?>

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="fas fa-memory"></i><?php echo constant('TI_MAIN_HEADING_STORY');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_STORY');?></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_STORY_ICON');?></label>
                                <div class="controls">
									<input type="text" class="validate[required]" name="fontawesome_icon" placeholder="<?php echo constant('TI_PLACEHOLDER_STORY_ICON');?>" value="<?php echo $result['story_fontawesome_icon'];?>"/>
                                   
                                </div> 
                            </div>
						   <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STORY_TITLE');?></label>
                                <div class="controls">

								<input type="text" class="validate[required]" name="title" placeholder="<?php echo constant('TI_PLACEHOLDER_STORY_TITLE');?>"  value="<?php echo $result['story_title'];?>"/>
								
                                </div>
                            </div>	
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STORY_YEAR');?> </label>
                                <div class="controls">

								<input type="text" class="validate[required]" name="story_year" placeholder="<?php echo constant('TI_LABEL_STORY_YEAR');?>"  value="<?php echo $result['story_year'];?>"/>
								
                                </div>
                            </div>		
                            

                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_LABEL_STORY_STORY');?></label>
                                <div class="controls">
                                     <div class="box closable-chat-box">
                                        <div class="box-content">
											<div class="chat-message-box">

											<textarea rows="5" cols="50" name="smalltext" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_STORY_STORY');?>"><?php echo $result['story_smalltext'];?></textarea>
											</div>	
											                                             
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


						<div class="form-actions">
							<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_STORY_EDIT_STORY');?></button>
							<a href="short-story.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
							<input type="hidden" value="Edit Story" name="submit">
							<input type="hidden" value="<?php echo encrypt_string($result['story_id']);?>" name="story_id">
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