<?php
include('include/configure.php');
include('login_check.php');
include('include/meta_tag.php');
include('include/main-header.php');
include('include/left-menu.php');
$languages = get_languages();
$message_success='';
$error='';


if (isset($_POST['submit']) and $_POST['subjects_id']!="") 
{ 
	$subjects_id= decrypt_string($_POST['subjects_id']);
	$answer_type='104';
	$question_status='1';
	$marks = isset($_POST['marks'])? $_POST['marks']: false;  

	$query_insert_question = mysqli_query($con,"INSERT INTO descriptive_question (subjects_id, answer_type, question_status, Marks) VALUES('".$subjects_id."', '".$answer_type."', '".$question_status."', '".$marks."')");
	$lastinsert_id=mysqli_insert_id($con);

	for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
	{
		$query_descriptive_question_description = mysqli_query($con,"INSERT INTO descriptive_question_description (question_id, subjects_id, languages_id, question, answer) VALUES('".$lastinsert_id."','".$subjects_id."','".$languages[$i]['id']."','".$_POST['question'][$languages[$i]['id']]."', '".$_POST['answer'][$languages[$i]['id']]."')"); 
	}	
	if($query_insert_question)
	{
		$message_success .= constant('TI_QUESTION_ADD_MESSAGE');			
	}
	else
	{
		$error .=  constant('TI_QUESTION_ADD_MYSQL_ERROR');
	}

	 	

}
if(!empty($_GET['subjects_id']))
{
	$subjects_id= decrypt_string($_GET['subjects_id']);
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
						<a href="#add" data-toggle="tab"><i class="icon-plus"></i><?php echo constant('TI_SUB_HEADING1_SUBJECTIVE_QUESTION');?></a>
					</li>					
				</ul>					

				<div style="float:right;margin-top:7px;margin-right:5px"><a href="subjective-questions.php" class="btn btn-black" rel="tooltip" data-placement="left" data-original-title="<?php echo constant('TI_BUTTON_BACK');?>"/><i class="fas fa-backspace"></i></a></div>
			</div>
	<div class="box-content padded">
		<div class="tab-content">        
		<?php include("message.php");?>
				<div class="tab-pane active" id="add" style="padding: 5px">
				  <form action="<?php $PHP_SELF ?>" method="post" accept-charset="utf-8" class="form-horizontal validatable" target="_top" enctype="multipart/form-data">
				
					<div class="padded">
						<div class="control-group">
							<label class="control-label"><?php echo constant('TI_LABEL_VIEWQUESTION_QUESTIONS_DESCRIPTIVE');?></label>
							<div class="controls">
							<?php
							for ($i = 0, $n = sizeof($languages); $i < $n; $i++) 
							{

							?>
							<div class="box closable-chat-box">
								<div class="box-content">
									<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
									<div class="chat-message-box">

											<textarea  name="question[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION');?>"></textarea>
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

							?>
							<div class="box closable-chat-box">
								<div class="box-content">
									<img src="include/languages/<?php echo $languages[$i]['directory'];?>/images/<?php echo $languages[$i]['image']?>" title="<?php echo $languages[$i]['name']?>"><br/><br/>
									<div class="chat-message-box">

											<textarea  name="answer[<?php echo $languages[$i]['id'];?>]" class="validate[required]" rows="5" placeholder="<?php echo constant('TI_PLACEHOLDER_VIEWQUESTION_WRITE_QUESTION');?>"></textarea>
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
								<input type="text" class="validate[required]" name="marks" maxlength="5"/>
							</div>
						</div>
					</div>		
					<div class="form-actions">
						<button type="submit" class="btn btn-gray"><?php echo constant('TI_BUTTON_VIEWQUESTION_ADD_QUESTION');?></button>
						<input type="hidden" value="Add Question" name="submit">
						<input type="hidden" value="<?php echo $_GET['sid'];?>" name="subjects_id">
						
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