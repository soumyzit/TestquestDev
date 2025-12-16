<?php
include('include/configure.php');
if(!in_array("4.1", $explode_permistion))//100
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


if(isset($_POST['submit']) and isset($_POST['subjects_id'])and isset($_POST['question_id'])) 
{ 	
	$subjects_id= decrypt_string($_POST['subjects_id']);
	$question_id= decrypt_string($_POST['question_id']);
	$marks = isset($_POST['marks'])? $_POST['marks']: false;  
	$query_update_question = mysqli_query($con,"update descriptive_question set Marks='".$marks."' where subjects_id='".$subjects_id."' and question_id='".$question_id."'");
	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
	{
		$query_update_descriptive_question_description = mysqli_query($con,"UPDATE descriptive_question_description SET question='".$_POST['question'][$languages[$i]['id']]."', answer='".$_POST['answer'][$languages[$i]['id']]."' where subjects_id='".$subjects_id."' and question_id='".$question_id."' and languages_id='".$languages[$i]['id']."'");
	}	
	if($query_update_question)
	{
		$message_success .= constant('TI_QUESTION_EDIT_MESSAGE');			
	}
	else
	{
		$error .=  constant('TI_QUESTION_EDIT_MYSQL_ERROR');
	}
}
if(!empty($_GET['sid']) and !empty($_GET['qid']))
{
	$subjects_id= decrypt_string($_GET['sid']);
	$question_id= decrypt_string($_GET['qid']);
	
	$query_result_descriptive_question=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM descriptive_question where subjects_id='".$subjects_id."' and question_id='".$question_id."'"));
}

	
?>

<div class="main-content">
	<div class="container-fluid" >
		<div class="row-fluid">
			<div class="area-top clearfix">
				<div class="pull-left header">
					<h3 class="title"> <i class="icon-question-sign"></i><?php echo constant('TI_MAIN_HEADING_SUBJECTIVE_QUESTION');?> </h3>
				</div>
			</div>
		</div>
	</div>
	<div class="container-fluid padded">
		<div class="box">
			<div class="box-header">    	
				<ul class="nav nav-tabs nav-tabs-left">
					<li class="active">
						<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING3_SUBJECTIVE_QUESTION');?></a>
					</li>
					
					
				</ul>	
					<div style="float:right;margin-top:3px;margin-right:3px"><a href="subjective-questions-view.php?sid=<?php echo $_GET['sid'];?>" class="btn btn-black"/><?php echo constant('TI_BUTTON_BACK');?> </a></div>
			</div>
	<div class="box-content padded">
		<div class="tab-content">        
		<?php include("message.php");?>
				<div class="tab-pane active" id="add" style="padding: 5px">
				  <form action="subjective-questions-edit.php?qid=<?php echo $_GET['qid'];?>&sid=<?php echo $_GET['sid'];?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" enctype="multipart/form-data">	
				
				
					<div class="padded">
						<div class="control-group">
							<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS_DESCRIPTIVE');?></label>
							<div class="controls">
							<?php
							for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
							{
								if($_GET['sid']!="" and $_GET['qid']!="")
								{
									$subjects_id= decrypt_string($_GET['sid']);
									$question_id= decrypt_string($_GET['qid']);
									$query_result=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM descriptive_question_description where subjects_id='".$subjects_id."' and question_id='".$question_id."' and languages_id='".$languages[$i]['id']."'"));

								}


							?>
							<div class="box closable-chat-box">
								<div class="box-content">
									<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
									<div class="chat-message-box">

											<textarea  name="question[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION');?>"><?php echo $query_result['question'];?></textarea>
											<script>
											CKEDITOR.replace( "question[<?php echo $languages[$i]['id'];?>]");
											 CKEDITOR.config.allowedContent = true;
											</script> 
									</div>								
								</div>
							</div>

							<?php														 
							}
							?>
							</div>
						</div>	
					</div>

					
					<div class="padded">
						<div class="control-group">
							<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_ANSWER_DESCRIPTIVE');?></label>
							<div class="controls">
							<?php
							for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
							{
								if($_GET['sid']!="" and $_GET['qid']!="")
								{
									$subjects_id= decrypt_string($_GET['sid']);
									$question_id= decrypt_string($_GET['qid']);
									$query_result_ans=mysqli_fetch_array(mysqli_query($con,"SELECT * FROM descriptive_question_description where subjects_id='".$subjects_id."' and question_id='".$question_id."' and languages_id='".$languages[$i]['id']."'"));

								}

							?>
							<div class="box closable-chat-box">
								<div class="box-content">
									<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
									<div class="chat-message-box">

											<textarea  name="answer[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION');?>"><?php echo $query_result_ans['answer'];?></textarea>
											<script>
											CKEDITOR.replace( "answer[<?php echo $languages[$i]['id'];?>]");
											 CKEDITOR.config.allowedContent = true;
											</script> 
									</div>								
								</div>
							</div>

							<?php														 
							}
							?>
							</div>
						</div>	
					</div>
					<div class="padded">                   
						<div class="control-group">
							<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_SET_MARKS');?></label>
							<div class="controls">
								<input type="text" class="validate[required]" name="marks" maxlength="5" value="<?php echo $query_result_descriptive_question['Marks'];?>"/>
							</div>
						</div>
					</div>		
					<div class="form-actions">
						<button type="submit" class="btn btn-gray"><?php echo 'Edit Question';?></button>
						<input type="hidden" value="Add Question" name="submit">
						<input type="hidden" value="<?php echo $_GET['sid'];?>" name="subjects_id">
						<input type="hidden" value="<?php echo $_GET['qid'];?>" name="question_id">						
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