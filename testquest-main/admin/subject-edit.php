<?php
include('include/configure.php');
if(!in_array("3", $explode_permistion))//100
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


if(isset($_POST['submit']) && $_POST['subjects_id']!="")
{	
	$subjects_id=decrypt_string($_POST['subjects_id']);
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++)
	{
		$query_update_subject = mysqli_query($con,"UPDATE subjects_description SET subject_name='".mysqli_real_escape_string($con,$_POST['subject_name'][$languages[$i]['id']])."', subject_description='".mysqli_real_escape_string($con,$_POST['subject_description'][$languages[$i]['id']])."' where subjects_id='".$subjects_id."' and languages_id='".$languages[$i]['id']."'"); 
    }		

	if($query_update_subject)
	{			
		$message_success .= constant('TI_MESSAGE_SUBJECT_SUCCESSFULLY_EDIT');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_SUBJECT_ERROR');
	}	
}




?>

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"><i class="icon-cube"></i><?php echo constant('TI_MAIN_HEADING_SUBJECT');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_SUBJECT');?></a>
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
                                <label class="control-label"><?php echo constant('TI_LABEL_SUBJECT_SUBJECT_NAME');?></label>
                                <div class="controls">
								<?php
									for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
									{

										if($_GET['sid']!="")
										{
											$subjects_id=decrypt_string($_GET['sid']);
											$query_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM subjects_description where subjects_id='".$subjects_id."' and languages_id='".$languages[$i]['id']."'"));

										}


									?>
									<input type="text" class="validate[required]" name="subject_name[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_SUBJECT_SUBJECTNAME');?>" value="<?php echo $query_result['subject_name'];?>"/>&nbsp;&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>

									<?php														 
									}
									?>
								</div>
                            </div>

							<div class="control-group">
								<label class="control-label"><?php echo constant('TI_LABEL_SUBJECT_SUBJECT_INFO');?></label>
								<div class="controls">
									

								<?php
							   for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
							   {
								   if($_GET['sid']!="")
									{
										$subjects_id=decrypt_string($_GET['sid']);
										$query_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM subjects_description where subjects_id='".$subjects_id."' and languages_id='".$languages[$i]['id']."'"));

									}

								?>
								<input type="text" class="validate[required]" name="subject_description[<?php echo $languages[$i]['id'];?>]" placeholder="<?php echo constant('TI_PLACEHOLDER_SUBJECT_INFO');?>" value="<?php echo $query_result['subject_description'];?>"/>&nbsp;&nbsp;<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>

								<?php														 
								}
								?>
								</div>
							</div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_SUBJECT_EDIT_SUBJECT');?> </button>
							<input type="hidden" value="edit subject" name="submit">
							<input type="hidden" value="<?php echo $_GET['sid'];?>" name="subjects_id">


							<a href="subject.php" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a>
                        </div>
                    </form>                
                </div>                
			</div>
			<!----CREATION FORM ENDS--->
            
		</div>
	</div>
</div>
</div>       
           <?php include("copyright.php");?>
		   </div>
	</div>
</body>
</html>