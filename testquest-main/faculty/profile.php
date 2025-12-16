<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');

$languages = get_languages();
$message_success='';
$error='';

if (isset($_POST['submit']) and isset($_POST['faculty_id'])) 
{	
	$faculty_name = isset($_POST['faculty_name'])? $_POST['faculty_name']: false;
	$faculty_phone = isset($_POST['faculty_phone'])? $_POST['faculty_phone']: false;
	$fatulty_address = isset($_POST['fatulty_address'])? $_POST['fatulty_address']: false;
	//$faculty_email = isset($_POST['faculty_email'])? $_POST['faculty_email']: false;
	

	 $query_update_faculty = "update faculty set faculty_name='".$faculty_name."', faculty_phone='".$faculty_phone."', fatulty_address='".$fatulty_address."' where faculty_id='".$_POST['faculty_id']."'";

	$result_faculty=mysqli_query($con,$query_update_faculty);
	if($result_faculty)
	{
		$message_success .= constant('TI_MESSAGE_FACULTY_EDIT_SUCCESS');
	}
	else
	{
		$error .=  constant('TI_MESSAGE_FACULTY_EDIT_MYSQL_ERROR');
	}
		
}

if(isset($_SESSION['faculty_id']))
{
	$faculty_id=$_SESSION['faculty_id'];
	$query_faculty=mysqli_query($con,"SELECT * FROM faculty where faculty_id='".$faculty_id."'");
	$faculty_result=mysqli_fetch_array($query_faculty);
}
?>
<script type="text/javascript">
$(document).ready(function () {
$("#showHide").click(function () {
	if ($("#password").attr("type")=="password") {
		$("#password").attr("type", "text");
	}
	else{
		$("#password").attr("type", "password");
	}

});
});
</script> 
	<div class="main-content">
		<div class="container-fluid" >
            <div class="row-fluid">
                <div class="area-top clearfix">
                    <div class="pull-left header">
                        <h3 class="title">
                        <i class="fas fa-chalkboard-teacher icon-1x"></i>
                        <?php echo constant('TI_MAIN_HEADING_FACULTY');?> </h3>
                    </div>
                </div>
            </div>
        </div>       
		<div class="container-fluid padded">
			<div class="box">
				<?php include("message.php");?>
					<div class="box-header">    
						<ul class="nav nav-tabs nav-tabs-left">
							<li class="active">
								<a href="#list" data-toggle="tab"><i class="icon-pencil"></i><?php echo constant('TI_SUB_HEADING3_FACULTY');?></a>
							</li>
							
						</ul>  
					</div>
					<div class="box-content padded">
						<div class="tab-content">        
							<div class="tab-pane box active" id="list">
								<div class="box-content">
									<form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top">	
										<div class="padded" style="padding-top:10px">                   
											<div class="control-group">
												<label class="control-label"><?php echo constant('TI_FACULTY_LABEL_FACULTY_NAME');?></label>
												<div class="controls">
												   <input type="text" name="faculty_name" value="<?php echo $faculty_result['faculty_name'];?>" class="validate[required]" />
												</div>
											</div>
										</div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_FACULTY_LABEL_PHONE');?></label>
                                <div class="controls">
                                   <input type="text" name="faculty_phone" value="<?php echo $faculty_result['faculty_phone'];?>" class="validate[required]"/>
                                </div>
                            </div>
                        </div>
						
						<div class="padded">  
							<div class="control-group">
                                <label class="control-label"><?php echo constant('TI_FACULTY_LABEL_ADDRESS');?></label>
                                <div class="controls">
                                    <div class="box closable-chat-box">
                                        <div class="box-content">
                                                <div class="chat-message-box">
                                                <textarea name="fatulty_address" id="ttt" rows="5" placeholder="Faculty addrss"><?php echo $faculty_result['fatulty_address'];?></textarea>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
						 </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_FACULTY_LABEL_FACULTY_EMAIL');?></label>
                                <div class="controls">
                                    <input type="text" class="validate[required,custom[email]]" name="faculty_email" value="<?php echo $faculty_result['faculty_email'];?>" readonly/>
                                </div>
                            </div>
                        </div>
						
						
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_FACULTY_LABEL_PASSWORD');?></label>
                                <div class="controls">
                                    <input type="password" value="<?php echo $faculty_result['faculty_password'];?>"  name="faculty_password" class="validate[required,minSize[8]]" id="password" readonly/>
									<div><input type="checkbox" id="showHide">&nbsp;<span>Show Password</span></div>
                                </div>
                            </div>
                        </div>
						<div class="padded">                   
                            <div class="control-group">
                                <label class="control-label"><?php echo constant('TI_FACULTY_LABEL_SUBJECT_NAME');?></label>
                                <div class="controls">
                                    <select name="faculty_subject_name[]" class="chzn-select" multiple readonly/>
										<?php
										
										$subject_id_array=explode(',',$faculty_result['faculty_subject_name']);

										$query=mysqli_query($con,"SELECT subjects.subjects_id, subjects.subjects_status,subjects_description.subject_name,subjects_description.languages_id FROM subjects INNER join subjects_description ON subjects.subjects_id = subjects_description.subjects_id where languages_id='".$_SESSION['faculty_languages_id']."'");


										while($row=mysqli_fetch_array($query))
										{ 
										?>
										                             	
										<option value="<?php echo $row['subjects_id'];?>" <?php if(in_array($row['subjects_id'], $subject_id_array)){echo 'selected="selected"';}?>><?php echo $row['subject_name'];?></option>
										<?php } ?>     
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_FACULTY_FACULTY_EDIT');?></button>
							<input type="hidden" value="Edit faculty" name="submit">
							<input type="hidden" value="<?php echo $faculty_id;?>" name="faculty_id">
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